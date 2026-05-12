<?php

namespace App\Http\Controllers;

use App\Enums\ReviewStatus;
use App\Jobs\AnalyzeResumeJob;
use App\Models\ResumeReview;
use App\Services\ResumeAnalyzerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function __construct(
        private ResumeAnalyzerService $analyzer
    ) {}

    /**
     * Show the upload form.
     */
    public function create(): View
    {
        $user = auth()->user();

        return view('reviews.create', [
            'remaining' => $user->remainingReviews(),
            'plan'      => $user->planLabel(),
            'unlimited' => $user->isUnlimited(),
        ]);
    }

    /**
     * Store uploaded resume, dispatch analysis job.
     * CheckUsageLimit middleware already verified limit before this run.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'job_title'       => 'nullable|string|max:255',
            'job_description' => 'required|string|min:50|max:5000',
            'resume'          => 'required|file|mimes:pdf|max:5120', // 5MB
        ]);

        $user = auth()->user();

        // Store the PDF
        $file = $request->file('resume');
        $filename = uniqid('resume_', true) . '.pdf';
        Storage::putFileAs('resumes', $file, $filename);

        // Extract text
        try {
            $filePath = Storage::path('resumes/' . $filename);
            $resumeText = $this->analyzer->extractText($filePath);
        } catch (\Exception $e) {
            Storage::delete('resumes/' . $filename);

            return back()
                ->withInput()
                ->withErrors(['resume' => $e->getMessage()]);
        }

        // create review record
        $review = ResumeReview::create([
            'user_id'         => $user->id,
            'job_title'       => $validated['job_title'],
            'job_description' => $validated['job_description'],
            'resume_filename' => $filename,
            'resume_text'     => $resumeText,
            'status'          => ReviewStatus::Pending,
        ]);

        // Increment usage counter
        //  MOVE INTO RESUME REVIEW JOB LATER - 
        // USAGE ONLY INCREASES FOR A VALID USAGE
        $user->incrementUsage();
        
        // Dispatch background analysis
        AnalyzeResumeJob::dispatch($review->id);

        return redirect()
            ->route('reviews.show', $review)
            ->with('success', 'Resume uploaded! Analysis is running - this page will update automatically.');
    }

    /**
     * Show review results.
     */
    public function show(ResumeReview $review): View
    {
        // Users can only see their own reviews
        abort_if($review->user_id !== auth()->id(), 403);

        return view('reviews.show', compact('review'));
    }

    /**
     * JSON status endpoint for frontend polling.
     */
    public function status(ResumeReview $review): JsonResponse
    {
        abort_if($review->user_id !== auth()->id(), 403);

        return response()->json([
            'status'        => $review->status,
            'overall_score' => $review->overall_score,
            'error_message' => $review->error_message,
        ]);
    }
}

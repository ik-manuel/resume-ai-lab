<?php

namespace App\Jobs;

use App\Enums\ReviewStatus;
use App\Models\ResumeReview;
use App\Services\ResumeAnalyzerService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AnalyzeResumeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 120;
    public int $backoff = 15;

    public function __construct(
        private readonly int $reviewId
    ) {}

    public function handle(ResumeAnalyzerService $analyzer): void
    {
        $review = ResumeReview::find($this->reviewId);

        if (!$review) {
            Log::warning('AnalyzeResumeJob: review not found', [
                'review_id' => $this->reviewId,
            ]);
            return;
        }

        if ($review->status === ReviewStatus::Completed) {
            return; // already processed — skip
        }

        try {
            $review->update(['status' => ReviewStatus::Processing]);

            $analysis = $analyzer->analyze($review);

            $review->update([
                'analysis'      => $analysis,
                'overall_score' => $analysis['overall_score'],
                'tokens_used'   => $analysis['tokens_used'] ?? 0,
                'status'        => ReviewStatus::Completed,
            ]);

        } catch (\Exception $e) {
            $review->update([
                'status'        => ReviewStatus::Failed,
                'error_message' => $e->getMessage(),
            ]);

            Log::error('AnalyzeResumeJob: failed', [
                'review_id' => $this->reviewId,
                'error'     => $e->getMessage(),
                'attempt'   => $this->attempts(),
            ]);

            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        $review = ResumeReview::find($this->reviewId);

        if ($review) {
            $review->update([
                'status'        => ReviewStatus::Failed,
                'error_message' => 'Analysis failed after multiple attempts. Please try again.',
            ]);
        }

        Log::error('AnalyzeResumeJob: permanently failed', [
            'review_id' => $this->reviewId,
            'error'     => $exception->getMessage(),
        ]);
    }
}
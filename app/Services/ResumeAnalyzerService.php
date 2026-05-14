<?php

namespace App\Services;

use App\Models\ResumeReview;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Smalot\PdfParser\Parser as PdfParser;

class ResumeAnalyzerService
{
    private string $apiKey;
    private string $model;
    private string $baseUrl; 

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->apiKey  = config('services.groq.api_key');
        $this->model   = config('services.groq.model', 'llama-3.3-70b-versatile');
        $this->baseUrl = config('services.groq.base_url');
    }

    /**
     * Extract plain text from an uploaded PDF resume.
     */
    public function extractText(string $filePath): string 
    {
        $parser = new PdfParser();
        $pdf    = $parser->parsefile($filePath);
        $text   = $pdf->getText();

        if (empty(trim($text))) {
            throw new \RuntimeException(
                'No text could be extracted from this PDF. ' .
                'Please ensure it is not a scanned image.'
            );
        }

        return trim($text);
    }

    /**
     * Send resume + job description to LLM and return structured analysis.
     */
    public function analyze(ResumeReview $review): array
    {
        $response = Http::timeout(60)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type'  => 'application/json',
            ])
            ->post($this->baseUrl . '/chat/completions', [ 
                'model'       => $this->model,
                'temperature' => 0.2,
                'max_tokens'  => 1500,
                'messages'    => [
                    [
                        'role'    => 'system',
                        'content' => $this->systemPrompt(),
                    ],
                    [
                        'role'    => 'user',
                        'content' => $this->buildPrompt($review),
                    ],
                ],
            ]);

        if (!$response->successful()) {
            throw new \RuntimeException(
                'Groq API error: ' . $response->body()
            );
        }

        $data = $response->json();

        if (!is_array($data)) {
            Log::error('ResumeAnalyzerService: invalid API JSON response', [
                'body' => $response->body(),
            ]);
            throw new \RuntimeException('Invalid API response: expected JSON object.');
        }

        $firstChoice = $this->extractChatResponse($data);

        if (!isset($firstChoice['message']['content'])) {
            throw new \RuntimeException('Invalid API response: missing message content in first choice.');
        }

        $content = $firstChoice['message']['content'];
        $tokens  = $data['usage']['total_tokens'] ?? 0;

        $analysis = $this->parseResponse($content);
        $analysis['tokens_used'] = $tokens;

        Log::info('ResumeAnalyzerService: analysis complete', [
            'review_id'     => $review->id,
            'overall_score' => $analysis['overall_score'],
            'tokens'        => $tokens,
        ]);

        return $analysis;
    }

    /**
     * Extract message content from the API response shape.
     */
    private function extractChatResponse(array $data): array
    {
        if (isset($data['choices']) && is_array($data['choices']) && count($data['choices']) > 0) {
            return $data['choices'][0];
        }

        if (isset($data['choice']) && is_array($data['choice'])) {
            return $data['choice'];
        }

        Log::error('ResumeAnalyzerService: unexpected API response shape', ['data' => $data]);
        throw new \RuntimeException('Invalid API response: missing or empty "choices" field.');
    }

    /**
     * System prompt
     */
    private function systemPrompt(): string
    {
        return <<<PROMPT
You are an expert resume reviewer and career coach with 15 years of experience
in technical hiring at top companies including Google, Stripe, and Shopify.

You analyze resumes against job descriptions and return structured, actionable feedback.

CRITICAL RULE: Respond with ONLY a valid JSON object.
No preamble. No explanation. No markdown code fences.
The response must be directly parseable by json_decode().

Required JSON structure:
{
  "overall_score": <integer 0-100>,
  "ats_score": <integer 0-100>,
  "summary": "<2-3 sentence overall assessment>",
  "recommendation": "<one of: Strong Hire | Hire | Maybe | No Hire> — <one sentence reason>",
  "top_strengths": ["<strength 1>", "<strength 2>", "<strength 3>"],
  "critical_gaps": ["<gap 1>", "<gap 2>"],
  "sections": {
    "experience": {
      "score": <integer 0-100>,
      "feedback": "<specific, actionable feedback>",
      "improvements": ["<concrete improvement 1>", "<concrete improvement 2>"]
    },
    "skills": {
      "score": <integer 0-100>,
      "feedback": "<specific, actionable feedback>",
      "improvements": ["<concrete improvement 1>", "<concrete improvement 2>"]
    },
    "education": {
      "score": <integer 0-100>,
      "feedback": "<specific, actionable feedback>",
      "improvements": ["<concrete improvement 1>"]
    },
    "format": {
      "score": <integer 0-100>,
      "feedback": "<specific, actionable feedback>",
      "improvements": ["<concrete improvement 1>", "<concrete improvement 2>"]
    }
  },
  "keyword_match": {
    "matched": ["<keyword from JD found in resume>"],
    "missing": ["<important keyword from JD not found in resume>"]
  }
}
PROMPT;
    }

    /**
     * Build prompt structure for LLM
     */
    private function buildPrompt(ResumeReview $review): string
    {
        $titleLine = $review->job_title
            ? "Job Title: {$review->job_title}\n\n"
            : '';

        // Truncate to stay within token limits
        $resumeText = substr($review->resume_text, 0, 4000);
        $jdText     = substr($review->job_description, 0, 2000);

        return <<<PROMPT
{$titleLine}JOB DESCRIPTION:
{$jdText}

---

RESUME:
{$resumeText}

---

Analyze this resume against the job description. Return ONLY the JSON object.
PROMPT;
    }

    /**
     * Parse Response
     */
    private function parseResponse(string $content): array
    {
        // Strip markdown fences if model added them despite instructions
        $content = preg_replace('/^```(?:json)?\s*/m', '', $content);
        $content = preg_replace('/\s*```$/m', '', $content);
        $content = trim($content);

        $parsed = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('ResumeAnalyzerService: JSON parse failed', [
                'error'   => json_last_error_msg(),
                'content' => substr($content, 0, 300),
            ]);

            throw new \RuntimeException(
                'AI returned an unexpected response format. Please try again.'
            );
        }

        // Validate required top-level fields
        foreach (['overall_score', 'summary', 'sections', 'keyword_match'] as $field) {
            if (!isset($parsed[$field])) {
                throw new \RuntimeException(
                    "AI response is missing required field: {$field}"
                );
            }
        }

        return $parsed;

    }
   
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendSurveyEmailRequest;
use App\Http\Requests\StoreSurveyRequest;
use App\Mail\SurveyResultsMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SurveyController extends Controller
{
    /**
     * Rank the desire factors and return the indexes of the top three.
     */
    public function store(StoreSurveyRequest $request): JsonResponse
    {
        $factorScores = $this->sumScoresPerFactor($request->validated('answers'));
        arsort($factorScores);
        $top3Keys = array_slice(array_keys($factorScores), 0, 3);

        return response()->json([
            'status' => 'success',
            'message' => 'backend received survey data',
            'datas' => $top3Keys,
        ], 200);
    }

    /**
     * Email the top three results to the given address.
     */
    public function sendEmail(SendSurveyEmailRequest $request): JsonResponse
    {
        try {
            Mail::to($request->validated('email'))
                ->send(new SurveyResultsMail($request->rankedResults(), $request->language()));
        } catch (Throwable $exception) {
            Log::error('Failed to send RMP survey results email.', [
                'exception' => $exception->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send email',
            ], 502);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Email sent successfully',
        ], 200);
    }

    /**
     * Sum the answers of each factor (every six answers form one factor).
     *
     * @param  list<int|string>  $answers
     * @return array<int, int>
     */
    private function sumScoresPerFactor(array $answers): array
    {
        $chunks = array_chunk(array_map('intval', $answers), StoreSurveyRequest::ANSWERS_PER_FACTOR);

        return array_map('array_sum', $chunks);
    }
}

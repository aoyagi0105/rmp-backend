<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Resend;

class SurveyController extends Controller
{
    public function store(Request $request)
    {
        $userAnswer = $request->answers;
        $chunked2DArray = array_chunk($userAnswer, 6);
        $sixPlusedUserAnswerArray = array_map('array_sum', $chunked2DArray);
        arsort($sixPlusedUserAnswerArray);
        $rankedKeys = array_keys($sixPlusedUserAnswerArray);
        $top3Keys = array_slice($rankedKeys, 0, 3);


        return response()->json([
            'status' => 'success',
            'message' => 'backend received survey data',
            'datas' => $top3Keys
        ], 200);
    }

    public function sixPlusedArray(array $arrayData): array {
        $chunks = array_chunk($arrayData, 6);
        $result = array_map('array_sum', $chunks);
        return $result;
    }

    public function sendEmail(Request $request)
    {
        $resend = Resend::client(env('RESEND_API_KEY'));

        $email = $request->input('email');
        $rank1Data = $request->input('rank1Data');
        $rank2Data = $request->input('rank2Data');
        $rank3Data = $request->input('rank3Data');

        Log::info('RMP Email Request Data:', [
            'email' => $email,
            'rank1' => $rank1Data,
            'rank2' => $rank2Data,
            'rank3' => $rank3Data,
        ]);


        // Here you would typically use a mail service to send the email.
        // For example, using Laravel's Mail facade:
        // Mail::to($email)->send(new YourMailableClass($subject, $message));

        $resend->emails()->send([
            'from' => 'onboarding@resend.dev',
            'to' => $email,
            'subject' => 'Your Survey Results',
            'html' => view('emails.survey_results', [
                'rank1Data' => $rank1Data,
                'rank2Data' => $rank2Data,
                'rank3Data' => $rank3Data
            ])->render()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Email sent successfully'
        ], 200);
    }
}

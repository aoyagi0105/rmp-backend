<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
}

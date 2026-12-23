@php
    $texts = [
        'ko' => ['title' => 'RMP 동기 진단 결과 리포트', 'intro' => '귀하의 RMP 진단 결과 상위 3가지 욕구 요인입니다.', 'rank' => ':n위'],
        'en' => ['title' => 'RMP Motivation Profile Report', 'intro' => 'Here are the top 3 desires from your RMP results.', 'rank' => 'Rank :n'],
        'ja' => ['title' => 'RMP 動機診断結果レポート', 'intro' => 'あなたのRMP診断結果の上位3つの欲求要因です。', 'rank' => ':n位'],
        'zh' => ['title' => 'RMP 动机测试结果报告', 'intro' => '以下是您RMP测试结果中排名前三的欲望因素。', 'rank' => '第:n名'],
    ];
    $lang = $lang ?? 'en';
    $t = $texts[$lang] ?? $texts['en'];
    $ranks = [$rank1Data, $rank2Data, $rank3Data];
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}">
<head>
    <meta charset="utf-8">
    <title>{{ $t['title'] }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>{{ $t['title'] }}</h2>
    <p>{{ $t['intro'] }}</p>

    <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

    @foreach ($ranks as $i => $rank)
        <h3>{{ str_replace(':n', $i + 1, $t['rank']) }}: {{ $rank['title'][$lang] ?? $rank['title']['en'] ?? '' }}</h3>
        <p style="white-space: pre-line;">{{ $rank['text'][$lang] ?? $rank['text']['en'] ?? '' }}</p>
    @endforeach
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>RMP Survey Results</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>RMP 동기 진단 결과 리포트</h2>
    <p>귀하의 RMP 진단 결과 상위 3가지 욕구 요인입니다.</p>

    <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

    <h3>1위: {{ $rank1Data['title']['ko'] ?? $rank1Data['title']['en'] ?? '' }}</h3>
    <p style="white-space: pre-line;">{{ $rank1Data['text']['ko'] ?? $rank1Data['text']['en'] ?? '' }}</p>

    <h3>2위: {{ $rank2Data['title']['ko'] ?? $rank2Data['title']['en'] ?? '' }}</h3>
    <p style="white-space: pre-line;">{{ $rank2Data['text']['ko'] ?? $rank2Data['text']['en'] ?? '' }}</p>

    <h3>3위: {{ $rank3Data['title']['ko'] ?? $rank3Data['title']['en'] ?? '' }}</h3>
    <p style="white-space: pre-line;">{{ $rank3Data['text']['ko'] ?? $rank3Data['text']['en'] ?? '' }}</p>
</body>
</html>
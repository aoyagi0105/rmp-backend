<?php

use App\Mail\SurveyResultsMail;
use Illuminate\Support\Facades\Mail;

/**
 * @return array{title: array<string, string>, text: array<string, string>}
 */
function rankData(string $name): array
{
    return [
        'title' => ['ko' => "{$name} 제목", 'en' => "{$name} title"],
        'text' => ['ko' => "{$name} 설명", 'en' => "{$name} description"],
    ];
}

/**
 * @return array<string, mixed>
 */
function emailPayload(array $overrides = []): array
{
    return array_merge([
        'email' => 'user@example.com',
        'lang' => 'ko',
        'rank1Data' => rankData('first'),
        'rank2Data' => rankData('second'),
        'rank3Data' => rankData('third'),
    ], $overrides);
}

it('returns the indexes of the top three factors', function () {
    $answers = array_merge(
        array_fill(0, 6, 1),
        array_fill(0, 6, 5),
        array_fill(0, 6, 3),
        array_fill(0, 6, 4),
    );

    $this->postJson('/api/survey', ['answers' => $answers])
        ->assertOk()
        ->assertJsonPath('datas', [1, 3, 2]);
});

it('rejects invalid survey answers', function (mixed $answers) {
    $this->postJson('/api/survey', ['answers' => $answers])
        ->assertUnprocessable()
        ->assertJsonValidationErrorFor('answers');
})->with([
    'missing' => [null],
    'not an array' => ['abc'],
    'not a multiple of six' => [array_fill(0, 7, 1)],
]);

it('rejects non numeric survey answers', function () {
    $this->postJson('/api/survey', ['answers' => array_fill(0, 6, 'x')])
        ->assertUnprocessable()
        ->assertJsonValidationErrorFor('answers.0');
});

it('sends the survey results email', function () {
    Mail::fake();

    $this->postJson('/api/email', emailPayload())
        ->assertOk()
        ->assertJsonPath('status', 'success');

    Mail::assertSent(SurveyResultsMail::class, function (SurveyResultsMail $mail): bool {
        return $mail->hasTo('user@example.com')
            && $mail->language === 'ko'
            && $mail->hasSubject('RMP 동기 진단 결과');
    });
});

it('falls back to english for unsupported languages', function () {
    Mail::fake();

    $this->postJson('/api/email', emailPayload(['lang' => 'fr']))->assertOk();

    Mail::assertSent(SurveyResultsMail::class, fn (SurveyResultsMail $mail): bool => $mail->language === 'en');
});

it('renders the ranked results in the email', function () {
    $mail = new SurveyResultsMail([rankData('first'), rankData('second'), rankData('third')], 'ko');

    $mail->assertSeeInHtml('1위: first 제목')
        ->assertSeeInHtml('third 설명');
});

it('escapes html in the email content', function () {
    $mail = new SurveyResultsMail([
        ['title' => ['en' => '<script>alert(1)</script>'], 'text' => ['en' => 'x']],
        rankData('second'),
        rankData('third'),
    ], 'en');

    $mail->assertDontSeeInHtml('<script>alert(1)</script>', false);
});

it('rejects an invalid email request', function () {
    Mail::fake();

    $this->postJson('/api/email', emailPayload(['email' => 'not-an-email', 'rank1Data' => 'x']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email', 'rank1Data']);

    Mail::assertNothingSent();
});

it('returns an error when sending fails', function () {
    Mail::shouldReceive('to->send')->andThrow(new RuntimeException('Resend down'));

    $this->postJson('/api/email', emailPayload())
        ->assertStatus(502)
        ->assertJsonPath('status', 'error');
});

it('rate limits the email endpoint', function () {
    Mail::fake();

    foreach (range(1, 3) as $attempt) {
        $this->postJson('/api/email', emailPayload())->assertOk();
    }

    $this->postJson('/api/email', emailPayload())->assertTooManyRequests();
});

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SurveyResultsMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Email subjects per language.
     *
     * @var array<string, string>
     */
    private const SUBJECTS = [
        'ko' => 'RMP 동기 진단 결과',
        'en' => 'Your RMP Motivation Profile Results',
        'ja' => 'RMP 動機診断結果',
        'zh' => 'RMP 动机测试结果',
    ];

    /**
     * Create a new message instance.
     *
     * @param  array{0: array<string, mixed>, 1: array<string, mixed>, 2: array<string, mixed>}  $rankedResults
     */
    public function __construct(
        public array $rankedResults,
        public string $language,
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: self::SUBJECTS[$this->language] ?? self::SUBJECTS['en'],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.survey_results',
            with: [
                'rank1Data' => $this->rankedResults[0],
                'rank2Data' => $this->rankedResults[1],
                'rank3Data' => $this->rankedResults[2],
                'lang' => $this->language,
            ],
        );
    }
}

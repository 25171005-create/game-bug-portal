<?php

namespace App\Mail;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReportAdminMail extends Mailable
{
use Queueable, SerializesModels;

/**
* public プロパティにすると、Blade 側では $this-> 不要で
* {{ $report->title}} のように直接参照できる。
*/
public function __construct(
public Report $report,
) {}

public function envelope(): Envelope
{
return new Envelope(
subject: '新しい報告が届きました：'.$this->report->title,
);
}

/**
* テキストメール。本文は resources/views/emails/report.blade.php。
* 名前付き引数 text: を使う（HTMLメールなら view: を使う）。
*/
public function content(): Content
{
return new Content(
text: 'emails.report',
);
}

public function attachments(): array
{
return [];
}
}

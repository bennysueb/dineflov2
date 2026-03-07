<?php

namespace App\Mail;

use App\Models\Member;
use App\Models\Restaurant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MemberWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Member $member,
        public Restaurant $restaurant,
        public string $portalUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Selamat Datang di {$this->restaurant->name}! 🎉",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.member.welcome');
    }

    public function attachments(): array
    {
        return [];
    }
}

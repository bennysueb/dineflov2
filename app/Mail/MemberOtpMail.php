<?php

namespace App\Mail;

use App\Models\Member;
use App\Models\Restaurant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MemberOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Member $member,
        public Restaurant $restaurant,
        public string $otp,
        public string $portalUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Kode OTP Login Portal Member - {$this->restaurant->name}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.member.otp');
    }

    public function attachments(): array
    {
        return [];
    }
}

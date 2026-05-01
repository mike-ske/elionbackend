<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class WelcomeEmail extends BaseMailTemplate
{
    public function __construct(public User $user)
    {
        $this->onQueue('emails');
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Welcome to TeslaInvest');
    }

    public function content(): Content
    {
        return new Content(
            htmlString: $this->shell(
                'Your TeslaInvest account is open',
                "Welcome {$this->user->name}. Your profile has been created and is pending email verification before secure funding tools are enabled."
            )
        );
    }
}

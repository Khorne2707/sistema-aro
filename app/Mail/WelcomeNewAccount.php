<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class WelcomeNewAccount extends Mailable
{
    public function __construct(
        public User $user,
        public string $password,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bienvenido a Sistema ARO — tus datos de acceso',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.welcome-new-account',
            with: [
                'name' => $this->user->name,
                'email' => $this->user->email,
                'password' => $this->password,
                'loginUrl' => route('login'),
            ],
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath(resource_path('documents/manual-de-usuario.pdf'))
                ->as('Sistema ARO - Manual de Usuario.pdf')
                ->withMime('application/pdf'),
        ];
    }
}

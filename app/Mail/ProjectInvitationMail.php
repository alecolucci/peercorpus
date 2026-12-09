<?php

namespace App\Mail;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Project $project;
    public string $role;
    public string $roleLabel;
    public string $targetLocale;

    public function __construct(Project $project, string $role, ?string $locale = null)
    {
        $this->project = $project;
        $this->role = $role;
        $this->targetLocale = $locale ?? app()->getLocale();
        $this->roleLabel = __('emails.roles.' . ($role === 'admin' ? 'admin' : 'collaborator'), [], $this->targetLocale);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('emails.invitation.subject', ['project' => $this->project->title], $this->targetLocale),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.project_invitation',
            with: [
                'roleLabel' => $this->roleLabel,
                'targetLocale' => $this->targetLocale,
            ],
        );
    }
}
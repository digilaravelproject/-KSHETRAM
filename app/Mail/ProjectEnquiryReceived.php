<?php

namespace App\Mail;

use App\Models\ProjectEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectEnquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ProjectEnquiry $enquiry)
    {
        $this->enquiry->loadMissing('project.builder');
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New project enquiry – '.($this->enquiry->project?->name ?? 'Kshetram Realty'));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.project-enquiry');
    }
}

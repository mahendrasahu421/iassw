<?php

namespace App\Mail;

use App\Models\EmailTemplate;
use App\Services\InvoicePdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DynamicTemplateMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $renderedSubject;
    public string $renderedBody;

    public function __construct(
        public EmailTemplate $template,
        public array $variables = [],
        ?string $subjectPrefix = null,
        public array $extraAttachments = [],
    ) {
        $rendered = $template->render($variables);
        $this->renderedSubject = ($subjectPrefix ? $subjectPrefix . ' ' : '') . $rendered['subject'];
        $this->renderedBody    = $rendered['body'];
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->renderedSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.dynamic-template',
            with: [
                'subjectLine' => $this->renderedSubject,
                'bodyHtml'    => $this->renderedBody,
                'layoutStyle' => $this->template->isInvoiceLayout() ? 'invoice' : 'letter',
            ],
        );
    }

    /**
     * Automatically attach the 2-page Official IASSW Invoice PDF for Invoice email templates,
     * plus any caller-supplied extra attachments.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        $items = [];

        if ($this->template->isInvoiceLayout()) {
            $vars = array_merge(EmailTemplate::sampleVariables(), $this->variables);
            $filename = InvoicePdfService::filename($vars);
            $items[] = Attachment::fromData(
                fn () => InvoicePdfService::generate($vars),
                $filename
            )->withMime('application/pdf');
        }

        foreach ($this->extraAttachments as $att) {
            if ($att instanceof Attachment) {
                $items[] = $att;
            } elseif (is_string($att) && is_file($att)) {
                $items[] = Attachment::fromPath($att);
            }
        }

        return $items;
    }
}

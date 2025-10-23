<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Modules\Tasks\Models\Task;

class TaskMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Task $task, private $action)
    {
        //
    }

    public function envelope(): Envelope
    {
        $subject = $this->action == 'create' ?  'New Task Created: ' :  'Task Is Done : ';
        return new Envelope(
            subject: $subject . ($this->task->title ?? 'Untitled Task'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: "task_email",
            with: [
                'task' => $this->task,
                'user' => $this->task->user,
                'action' => $this->action
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

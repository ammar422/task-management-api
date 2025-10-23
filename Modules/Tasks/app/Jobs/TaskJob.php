<?php

namespace Modules\Tasks\Jobs;

use Illuminate\Bus\Queueable;
use Modules\Tasks\Models\Task;
use Illuminate\Queue\SerializesModels;
use App\Notifications\TaskNotification;
use Illuminate\Queue\InteractsWithQueue;
use Modules\Audit\Services\AuditService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class TaskJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(private $action, private $user_id, private Task $entity, private $send = false) {}

    /**
     * Execute the job.
     */
    public function handle(AuditService $auditService): void
    {
        $auditService->log($this->user_id, $this->action, 'Task', $this->entity->id, $this->entity->toArray());

        if ($this->send === true) {
            $user = $this->entity->user;
            $user->notify(new TaskNotification($this->entity, $this->action));
        }
    }
}

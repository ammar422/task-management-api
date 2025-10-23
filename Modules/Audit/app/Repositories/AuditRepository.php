<?php

namespace Modules\Audit\Repositories;

use Modules\Audit\Models\Audit;

class AuditRepository
{
    public function createLog($user_id, $action, $entity, $entity_id, $changes)
    {
        Audit::create([
            'user_id' =>  $user_id,
            'action' =>  $action,
            'entity' => $entity,
            'entity_id' => $entity_id,
            'changes' => $changes
        ]);
    }
}

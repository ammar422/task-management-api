<?php

namespace Modules\Audit\Services;

use Modules\Audit\Repositories\AuditRepository;

class AuditService
{
    public function __construct(private AuditRepository $auditRepository) {}

    public function log($user_id, $action, $entity, $entity_id, $changes)
    {
        return $this->auditRepository->createLog($user_id, $action, $entity, $entity_id, $changes);
    }
}

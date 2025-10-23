<?php
namespace Modules\Audit\Services;

use Modules\Audit\Models\Audit;
use Modules\Audit\Repositories\AuditRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class AuditService
{
    public function __construct(private AuditRepository $auditRepository) {}


    public function log(string $userId, string $action, string $entity, string $entityId, $changes = null): Audit
    {
        return $this->auditRepository->create([
            'user_id' => $userId,
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'changes' => $changes,
        ]);
    }


    public function getLogsForUser(string $userId, array $filters = []): LengthAwarePaginator
    {
        return $this->auditRepository->getLogsForUser($userId, $filters);
    }


    public function getAllLogs(array $filters = []): LengthAwarePaginator
    {
        return $this->auditRepository->getAllLogs($filters);
    }


    public function getEntityLogs(string $entity, string $entityId): LengthAwarePaginator
    {
        return $this->auditRepository->getEntityLogs($entity, $entityId);
    }


    public function getRecentActivity(int $limit = 10)
    {
        return $this->auditRepository->getRecentActivity($limit);
    }
}

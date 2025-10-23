<?php
// Modules/Audit/Repositories/AuditRepository.php
namespace Modules\Audit\Repositories;

use Modules\Audit\Models\Audit;
use Illuminate\Pagination\LengthAwarePaginator;

class AuditRepository
{

    public function create(array $data): Audit
    {
        return Audit::create($data);
    }


    public function getLogsForUser(string $userId, array $filters = []): LengthAwarePaginator
    {
        $query = Audit::with('user')->where('user_id', $userId);

        return $this->applyFilters($query, $filters)
            ->orderBy('created_at', 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }


    public function getAllLogs(array $filters = []): LengthAwarePaginator
    {
        $query = Audit::with('user');

        return $this->applyFilters($query, $filters)
            ->orderBy('created_at', 'desc')
            ->paginate($filters['per_page'] ?? 20);
    }


    public function getEntityLogs(string $entity, string $entityId): LengthAwarePaginator
    {
        return Audit::with('user')
            ->where('entity', $entity)
            ->where('entity_id', $entityId)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
    }


    public function getRecentActivity(int $limit = 10)
    {
        return Audit::with('user')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    private function applyFilters($query, array $filters)
    {
        if (!empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (!empty($filters['entity'])) {
            $query->where('entity', $filters['entity']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        return $query;
    }
}

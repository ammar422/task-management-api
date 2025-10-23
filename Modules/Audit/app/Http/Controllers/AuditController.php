<?php
namespace Modules\Audit\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use Modules\Audit\Services\AuditService;
use Modules\Audit\Transformers\AuditResource;

class AuditController extends Controller
{
    public function __construct(private AuditService $auditService) {}

    /**
     * @OA\Get(
     *     path="/admin/audit-logs",
     *     summary="Get all audit logs (Admin only)",
     *     tags={"Audit"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="action", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="entity", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="user_id", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="date_from", in="query", @OA\Schema(type="string", format="date")),
     *     @OA\Parameter(name="date_to", in="query", @OA\Schema(type="string", format="date")),
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function index(Request $request)
    {
        $filters = $request->only(['action', 'entity', 'user_id', 'date_from', 'date_to']);
        $logs = $this->auditService->getAllLogs($filters);

        return ApiResponse::success(
            data: AuditResource::collection($logs)
        );
    }

    /**
     * @OA\Get(
     *     path="/user/audit-logs",
     *     summary="Get current user's audit logs",
     *     tags={"Audit"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="action", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="entity", in="query", @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function userLogs(Request $request)
    {
        $filters = $request->only(['action', 'entity']);
        $logs = $this->auditService->getLogsForUser($request->user()->id, $filters);

        return ApiResponse::success(
            data: AuditResource::collection($logs)
        );
    }

    /**
     * @OA\Get(
     *     path="/admin/audit-logs/entity/{entity}/{entityId}",
     *     summary="Get audit logs for specific entity",
     *     tags={"Audit"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="entity", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Parameter(name="entityId", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function entityLogs(string $entity, string $entityId)
    {
        $logs = $this->auditService->getEntityLogs($entity, $entityId);

        return ApiResponse::success(
            data: AuditResource::collection($logs)
        );
    }

    /**
     * @OA\Get(
     *     path="/admin/audit-logs/recent",
     *     summary="Get recent activity",
     *     tags={"Audit"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function recentActivity(Request $request)
    {
        $limit = $request->get('limit', 10);
        $activity = $this->auditService->getRecentActivity($limit);

        return ApiResponse::success(
            data: AuditResource::collection($activity)
        );
    }
}

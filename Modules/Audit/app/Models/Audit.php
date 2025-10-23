<?php

namespace Modules\Audit\Models;

use Modules\Users\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Audit\Database\Factories\AuditFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @OA\Schema(
 *     schema="AuditLog",
 *      type="object",
 *     @OA\Property(property="id", type="string", format="uuid"),
 *     @OA\Property(property="action", type="string", example="created"),
 *     @OA\Property(property="entity", type="string", example="Task"),
 *     @OA\Property(property="entity_id", type="string", format="uuid"),
 *     @OA\Property(property="changes", type="object"),
 *     @OA\Property(property="user", type="object",
 *         @OA\Property(property="id", type="string", format="uuid"),
 *         @OA\Property(property="name", type="string"),
 *         @OA\Property(property="email", type="string")
 *     ),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="created_at_human", type="string")
 * )
 */
class Audit extends Model
{
    use HasFactory, SoftDeletes, HasUuids;


    protected $table = "audit_logs";
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'action',
        'entity',
        'entity_id',
        'changes',
    ];


    protected $casts = [
        'changes'    => 'array',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function newFactory(): AuditFactory
    {
        return AuditFactory::new();
    }
}

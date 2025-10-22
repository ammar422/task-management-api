<?php

namespace Modules\Tasks\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Tasks\Database\Factories\TaskFactory;
use Modules\Users\Models\User;

/**
 * @OA\Schema(
 *     schema="Task",
 *     title="Task",
 *     description="Task model schema",
 *     type="object",
 *     @OA\Property(property="id", type="string", format="uuid", example="3fa85f64-5717-4562-b3fc-2c963f66afa6"),
 *     @OA\Property(property="title", type="string", example="Fix login issue"),
 *     @OA\Property(property="description", type="string", example="Resolve error when users try to log in."),
 *     @OA\Property(property="status", type="string", enum={"pending", "in_progress", "done"}, example="pending"),
 *     @OA\Property(property="priority", type="string", enum={"low", "medium", "high"}, example="medium"),
 *     @OA\Property(property="due_date", type="string", format="date", example="2025-10-30"),
 *     @OA\Property(property="user_id", type="string", format="uuid", example="f221c6d5-e4a3-44a0-8f0c-8f382fd5c1d9"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2025-10-21T12:34:56Z"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-10-20T09:00:00Z"),
 *     @OA\Property(property="deleted_at", type="string", format="date-time", nullable=true, example=null)
 * )
 */

class Task extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'user_id',
    ];
    protected $casts = [
        'due_date' => 'datetime'
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function newFactory(): TaskFactory
    {
        return TaskFactory::new();
    }
}

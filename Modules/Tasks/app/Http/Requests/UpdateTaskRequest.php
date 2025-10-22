<?php

namespace Modules\Tasks\Http\Requests;

use App\Http\Helpers\ApiResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * @OA\Schema(
 *     schema="UpdateTaskRequest",
 *     type="object",
 *     @OA\Property(property="title", type="string", example="Update Swagger docs"),
 *     @OA\Property(property="description", type="string", example="Improve schema definitions"),
 *     @OA\Property(property="status", type="string", enum={"pending", "in_progress", "done"}, example="in_progress"),
 *     @OA\Property(property="priority", type="string", enum={"low", "medium", "high"}, example="medium"),
 *     @OA\Property(property="due_date", type="string", format="date", example="2025-10-29")
 * )
 */

class UpdateTaskRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'status' => 'sometimes|string|in:pending,in_progress,done',
            'priority' => 'sometimes|string|in:low,medium,high',
            'due_date' => 'sometimes|date|after_or_equal:today',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('api')->check();
    }
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            ApiResponse::validationError($validator->errors())
        );
    }
}

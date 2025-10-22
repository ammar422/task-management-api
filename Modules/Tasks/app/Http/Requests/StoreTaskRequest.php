<?php

namespace Modules\Tasks\Http\Requests;

use App\Http\Helpers\ApiResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;



/**
 * @OA\Schema(
 *     schema="StoreTaskRequest",
 *     type="object",
 *     required={"title", "description", "status", "priority", "due_date"},
 *     @OA\Property(property="title", type="string", example="Write Swagger docs"),
 *     @OA\Property(property="description", type="string", example="Document all API endpoints"),
 *     @OA\Property(property="status", type="string", enum={"pending", "in_progress", "done"}, example="pending"),
 *     @OA\Property(property="priority", type="string", enum={"low", "medium", "high"}, example="high"),
 *     @OA\Property(property="due_date", type="string", format="date", example="2025-10-25")
 * )
 */

class StoreTaskRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|string|in:pending,in_progress,done',
            'priority' => 'required|string|in:low,medium,high',
            'due_date' => 'required|date|after_or_equal:today',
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

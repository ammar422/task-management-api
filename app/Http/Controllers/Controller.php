<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Task Management API",
 *     description="API documentation for the Task Management system"
 * )
 *
 * @OA\Parameter(
 *     name="Accept",
 *     in="header",
 *     required=true,
 *     @OA\Schema(type="string", default="application/json")
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="API Server"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Enter token in the format: Bearer {your_token}"
 * )
 */
abstract class Controller
{
    //
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRoleRequest;
use App\Models\User;
use App\Services\UserRoleService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class UserRoleController extends Controller
{
    use ApiResponse;

    public function __construct(private UserRoleService $userRoleService) {}

    public function sync(UserRoleRequest $request, User $user): JsonResponse
    {
        $user = $this->userRoleService->syncRoles(
            $user,
            $request->validated('role_ids')
        );

        return $this->successResponse(
            $user,
            'User roles updated successfully.'
        );
    }
}

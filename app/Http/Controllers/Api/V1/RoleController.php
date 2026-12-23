<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use App\Http\Requests\RolePermissionRequest;
use App\Models\Role;
use App\Services\RoleService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class RoleController extends Controller
{
    use ApiResponse;

    public function __construct(private RoleService $roleService) {}

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Role::class);

        $roles = $this->roleService->rolesList();

        return $this->successResponse(
            $roles,
            'Roles fetched successfully.'
        );
    }

    public function store(RoleRequest $roleRequest): JsonResponse
    {
        $role = $this->roleService->create(
            $roleRequest->validated()
        );

        return $this->successResponse(
            $role,
            'Role created successfully.',
            Response::HTTP_CREATED
        );
    }

    public function show(Role $role): JsonResponse
    {
        $this->authorize('view', $role);

        $role = $this->roleService->show($role);

        return $this->successResponse(
            $role,
            'Role fetched successfully.'
        );
    }

    public function update(
        RoleRequest $roleRequest,
        Role $role
    ): JsonResponse {
        $this->authorize('update', $role);

        $role = $this->roleService->update(
            $role,
            $roleRequest->validated()
        );

        return $this->successResponse(
            $role,
            'Role updated successfully.'
        );
    }

    public function destroy(Role $role): JsonResponse
    {
        $this->authorize('delete', $role);

        $this->roleService->delete($role);

        return $this->successResponse(
            null,
            'Role deleted successfully.'
        );
    }

    public function syncPermissions(
        RolePermissionRequest $request,
        Role $role
    ): JsonResponse {
        $role = $this->roleService->syncPermissions(
            $role,
            $request->validated('permission_ids')
        );

        return $this->successResponse(
            $role,
            'Role permissions updated successfully.'
        );
    }
}
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class PermissionController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Permission::class);

        $permissions = Permission::query()
            ->select('id', 'name', 'slug')
            ->orderBy('name')
            ->get();

        return $this->successResponse(
            $permissions,
            'Permissions fetched successfully.'
        );
    }
}

<?php

namespace App\Http\Middleware;

use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function __construct(
        private TenantContext $tenantContext
    ) {}

    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated',
            ], 401);
        }

        if ($user->tenant_id === null) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant access required',
            ], 403);
        }

        if (! $user->tenant?->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant is inactive or unavailable',
            ], 403);
        }

        $this->tenantContext->setTenantId(
            $user->tenant_id
        );

        return $next($request);
    }
}

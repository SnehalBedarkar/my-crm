<?php

namespace App\Models\Concerns;

use App\Models\Scopes\TenantScope;
use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Model;
use LogicException;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function (Model $model): void {

            $tenantContext = app(TenantContext::class);

            if (! $tenantContext->hasTenant()) {
                throw new LogicException(
                    'Tenant context has not been established.'
                );
            }

            $tenantId = $tenantContext->getTenantId();

            if ($model->tenant_id !== null
                && (int) $model->tenant_id !== $tenantId) {
                throw new LogicException(
                    'Cross-tenant record creation is not allowed.'
                );
            }

            $model->tenant_id = $tenantId;
        });

        static::updating(function (Model $model): void {

            if ($model->isDirty('tenant_id')) {
                throw new LogicException(
                    'Changing tenant ownership is not allowed.'
                );
            }

        });
    }
}

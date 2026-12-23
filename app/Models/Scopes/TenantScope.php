<?php

namespace App\Models\Scopes;

use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use LogicException;

class TenantScope implements Scope
{
    public function apply(
        Builder $builder,
        Model $model
    ): void {
        $tenantContext = app(TenantContext::class);

        if (! $tenantContext->hasTenant()) {
            throw new LogicException(
                'Tenant context has not been established.'
            );
        }

        $builder->where(
            $model->qualifyColumn('tenant_id'),
            $tenantContext->getTenantId()
        );
    }
}

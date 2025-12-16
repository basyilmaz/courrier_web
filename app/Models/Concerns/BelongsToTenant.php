<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Support\Tenancy\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::creating(function (Model $model): void {
            $tenant = TenantContext::getTenant();

            if ($tenant && empty($model->tenant_id)) {
                $model->tenant_id = $tenant->id;
            }
        });

        static::addGlobalScope('tenant', function (Builder $builder): void {
            $tenant = TenantContext::getTenant();

            if (! $tenant) {
                return;
            }

            /** @var Model $model */
            $model = $builder->getModel();

            $builder->where(
                $model->getTable().'.tenant_id',
                $tenant->id
            );
        });
    }

    public function scopeForCurrentTenant(Builder $query): Builder
    {
        $tenant = TenantContext::getTenant();

        if (! $tenant) {
            return $query;
        }

        return $query->where(
            $this->getTable().'.tenant_id',
            $tenant->id
        );
    }

    public function getTenantIdColumn(): string
    {
        return 'tenant_id';
    }
}
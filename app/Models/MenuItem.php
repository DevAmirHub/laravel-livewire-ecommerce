<?php

namespace App\Models;

use App\Traits\IsTenantModel;
use Biostate\FilamentMenuBuilder\Models\MenuItem as BaseMenuItem;
use Illuminate\Support\Collection;

class MenuItem extends BaseMenuItem
{
    use IsTenantModel;

    protected static function booted(): void
    {
        static::saving(function (self $item): void {
            if ($item->route_parameters === null) {
                $item->route_parameters = [];
            }
        });
    }

    public function resolveRoute(): string
    {
        return route($this->route, $this->normalizedRouteParameters()->pluck('value', 'key')->toArray());
    }

    protected function normalizedRouteParameters(): Collection
    {
        return $this->route_parameters ?? collect();
    }
}

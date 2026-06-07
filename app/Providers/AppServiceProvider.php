<?php

namespace App\Providers;

use App\Models\Permission;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(fn ($user) => $user->isAdmin() ? true : null);

        foreach ($this->permissionKeys() as $permissionKey) {
            Gate::define($permissionKey, fn ($user) => $user->hasPermission($permissionKey));
        }
    }

    private function permissionKeys(): array
    {
        try {
            if (class_exists(Permission::class) && \Illuminate\Support\Facades\Schema::hasTable('permissions')) {
                return Permission::pluck('key')->all();
            }
        } catch (\Throwable) {
            //
        }

        return [
            'users.manage',
            'projects.view',
            'projects.manage',
            'employees.view',
            'employees.manage',
            'worklogs.view',
            'worklogs.manage',
            'salaries.view',
            'salaries.manage',
            'warehouse.view',
            'warehouse.manage',
            'financial.view',
            'financial.manage',
            'reports.view',
        ];
    }
}

<?php

namespace App\Providers;

use App\Models\Shipment;
use App\Models\User;
use App\Policies\ShipmentPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Shipment::class => ShipmentPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();

        Gate::define('admin', fn (User $user) => $user->isAdmin());
        Gate::define('adminOrOperator', fn (User $user) => $user->hasRole(['admin', 'operator']));
    }
}

<?php
namespace App\Providers;

use App\Models\Project;
use App\Models\ResourceItem;
use App\Models\Task;
use App\Models\User;
use App\Policies\ProjectPolicy;
use App\Policies\ResourceItemPolicy;
use App\Policies\TaskPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Project::class => ProjectPolicy::class,
        ResourceItem::class => ResourceItemPolicy::class,
        Task::class => TaskPolicy::class,
        User::class => UserPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('access-filament', fn (User $user): bool => $user->hasRole('admin'));
        Gate::define('manage-users', fn (User $user): bool => $user->hasRole('admin'));
        Gate::define('manage-projects', fn (User $user): bool => $user->hasAnyRole(['admin', 'project_manager']));
        Gate::define('work-on-tasks', fn (User $user): bool => $user->hasAnyRole(['admin', 'project_manager', 'worker']));
    }
}

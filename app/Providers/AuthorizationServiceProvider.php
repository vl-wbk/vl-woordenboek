<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\User;
use App\Policies\AuditPolicy;
use App\Policies\BanPolicy;
use App\Policies\ExportPolicy;
use App\Policies\PasskeyPolicy;
use App\Policies\ThreadPolicy;
use App\UserTypes;
use Cmgmyr\Messenger\Models\Thread;
use Cog\Laravel\Ban\Models\Ban;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use OwenIt\Auditing\Models\Audit;
use Spatie\LaravelPasskeys\Models\Passkey;

/**
 * Class AuhtorizationServiceProvider
 *
 * TThe service provider is primarily rersponsible for registering authorization policies with the Gate facade?
 * It's particularly useful for associating policies with Eloquent models that reside outside of the application's core 'app' directory; such as models provided by Composer packages.
 * In this specific case, it registers the 'BanPolicy' with the 'Ban' model from the 'cog/laravel-ban' package.
 * This ensuire that when authorization checks are performed against the 'ban' model instances, the 'BanPolicy' will be used to determine whether the action is allowed.
 * By explicitly registering for external models, we ensure that Laravels authorization system correctly recognizes and applies the appropriate access control rules.µ
 *
 * @package App\Providers
 */
final class AuthorizationServiceProvider extends ServiceProvider
{
    /**
     * Register any application authentication / authorization services.
     *
     * This method is called during the application's boot process.
     * It's where we define the policy mappings using the `Gate::policy()` method.
     */
    public function boot(): void
    {
        Gate::policy(Ban::class, BanPolicy::class);
        Gate::policy(Audit::class, AuditPolicy::class);
        Gate::policy(Export::class, ExportPolicy::class);
		Gate::policy(Thread::class, ThreadPolicy::class);
        Gate::policy(Passkey::class, PasskeyPolicy::class);

        Gate::define('translator', function (User $user): bool {
            return $user->can('vertalingen');
        });

        Gate::define('viewSuggestionQueue', function (User $user): bool {
            return $user->user_type->isNot(UserTypes::Normal);
        });

        Gate::define('viewIncomingSuggestions', function (User $user): bool {
            return $user->user_type->in(enums: [UserTypes::EditorInChief, UserTypes::Developer, UserTypes::Administrators]);
        });

        Gate::define('viewOwnDrafts', function (User $user): bool {
            return $user->user_type->isNot(UserTypes::Normal);
        });

        Gate::define('viewOwnRejections', function (User $user): bool {
            return $user->user_type->isNot(UserTypes::Normal);
        });
    }
}

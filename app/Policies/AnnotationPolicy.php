<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Annotation;
use App\Models\Article;
use App\Models\User;
use App\UserTypes;
use Carbon\CarbonInterface;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Pennant\Feature;

final readonly class AnnotationPolicy
{
    public const string Create = 'create';
    public const string Delete = 'delete';

    public const int RATE_LIMIT = 10;
    public const int RATE_WINDOW_SECONDS = 3600;

    private const int MIN_ACCOUNT_AGE_MINUTES = 10;

    public static function rateLimitKey(User $user): string
    {
        return 'annotation-save:'.$user->getKey();
    }

    public function create(User $user, Article $article): Response
    {
        if (! Feature::for($user)->active('annotations') || $user->isBanned()) {
            return Response::deny('Je kunt niet annoteren met een beperkt account.');
        }

        if (! $user->hasVerifiedEmail()) {
            return Response::deny('Bevestig eerst je e-mailadres om te annoteren.');
        }

        if ($article->isArchived()) {
            return Response::deny('Je kunt momenteel niet annoteren op een gearchiveerd artikel.');
        }

        if ($this->isTooNew($user)) {
            return Response::deny('Nieuwe accounts kunnen pas na enkele minuten annoteren. Probeer het straks opnieuw.');
        }

        if ($this->hasReachedRateLimit($user)) {
            return Response::deny($this->rateLimitMessage($user));
        }

        return Response::allow();
    }

    public function delete(User $user, Annotation $annotation): Response
    {
        $allowedUserTypes = [UserTypes::Administrators, UserTypes::Developer, UserTypes::CommunityModerator];

        return ($annotation->user_id === $user->getKey() || $user->user_type->in(enums: $allowedUserTypes))
            ? Response::allow()
            : Response::deny();
    }

    private function isTooNew(User $user): bool
    {
        return $user->created_at->gt(now()->subMinutes(self::MIN_ACCOUNT_AGE_MINUTES));
    }

    private function hasReachedRateLimit(User $user): bool
    {
        return RateLimiter::tooManyAttempts(self::rateLimitKey($user), self::RATE_LIMIT);
    }

    private function rateLimitMessage(User $user): string
    {
        $wait = now()
            ->addSeconds(RateLimiter::availableIn(self::rateLimitKey($user)))
            ->diffForHumans(syntax: CarbonInterface::DIFF_ABSOLUTE);

        return "Je hebt de limiet bereikt. Probeer het over {$wait} opnieuw.";
    }
}

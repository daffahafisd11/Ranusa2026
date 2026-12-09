<?php

namespace App\Providers;

use App\Models\Business;
use App\Models\Review;
use App\Models\Submission;
use App\Models\Transaction;
use App\Policies\BusinessPolicy;
use App\Policies\ReviewPolicy;
use App\Policies\SubmissionPolicy;
use App\Policies\TransactionPolicy;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale', 'id'));

        Gate::policy(Business::class, BusinessPolicy::class);
        Gate::policy(Submission::class, SubmissionPolicy::class);
        Gate::policy(Review::class, ReviewPolicy::class);
        Gate::policy(Transaction::class, TransactionPolicy::class);

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(10)->by($request->input('email') . '|' . $request->ip());
        });

        RateLimiter::for('interactions', function (Request $request) {
            return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());
        });
    }
}

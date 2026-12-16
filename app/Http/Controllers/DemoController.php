<?php

namespace App\Http\Controllers;

use App\Actions\Demo\CreateDemoAccount;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * "Try the demo": signs a visitor in to a new throwaway employer account.
 * POST only, so link previews and crawlers can't create accounts. Rate limited
 * per IP address (the "demo" limiter in AppServiceProvider), and capped in total.
 */
class DemoController extends Controller
{
    public function store(Request $request, CreateDemoAccount $createDemoAccount): RedirectResponse
    {
        abort_unless(config()->boolean('demo.enabled'), 404);

        // Clear out expired demos first, so the site needs no scheduler to stay tidy
        // (the hourly `model:prune` in routes/console.php does the same where one runs).
        (new User)->pruneAll();

        if (User::query()->whereNotNull('demo_expires_at')->count() >= config()->integer('demo.max_accounts')) {
            return to_route('login')->with('status', __('The demo is busy right now. Please try again in a little while.'));
        }

        Auth::login($createDemoAccount());
        $request->session()->regenerate();

        return to_route('dashboard')->with('status', __('Welcome to the demo! Try editing your company, or post a job.'));
    }
}

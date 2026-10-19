<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Local-only shortcut to sign in as a seeded user, so contributors can work on
 * member and admin pages before the real login flow exists. The route is only
 * registered when APP_ENV=local (see routes/dev.php).
 */
class DevLoginController extends Controller
{
    public function __invoke(Role $role): RedirectResponse
    {
        abort_unless(app()->isLocal(), 404);

        $user = User::query()->where('role', $role)->firstOrFail();

        Auth::login($user);

        return redirect()->route($role === Role::Admin ? 'admin.dashboard' : 'member.dashboard');
    }
}

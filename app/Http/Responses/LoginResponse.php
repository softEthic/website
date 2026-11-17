<?php

namespace App\Http\Responses;

use App\Models\User;
use App\Support\AccountGate;
use Illuminate\Http\JsonResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

/**
 * After sign-in (AUTH-LOGIN-04): back to the page the user was trying to
 * open, otherwise to their own home (see AccountGate::home()). Bound in
 * FortifyServiceProvider, as the Fortify docs describe.
 */
class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): Response
    {
        if ($request->wantsJson()) {
            return new JsonResponse(['two_factor' => false]);
        }

        $user = $request->user();

        return redirect()->intended($user instanceof User ? AccountGate::home($user) : route('member.dashboard'));
    }
}

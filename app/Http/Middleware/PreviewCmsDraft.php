<?php

namespace App\Http\Middleware;

use App\Cms\Cms;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Symfony\Component\HttpFoundation\Response;

/**
 * Shows a document's draft when the URL has `?cms_preview=<key>` and a valid
 * temporary signature (created from the admin editor, ADM-CMS-03).
 */
class PreviewCmsDraft
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->query('cms_preview');

        if (is_string($key) && ! $request->hasValidSignature()) {
            throw new InvalidSignatureException;
        }

        app(Cms::class)->preview(is_string($key) ? $key : null);

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTaskOwner
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $task = $request->route('task');

        // BUG 2: Salah pengecekan kepemilikan auth()->id() (terbalik: menolak owner, mengizinkan non-owner)
        if ($task && $task->user_id === auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}

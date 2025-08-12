<?php
    namespace App\Http\Middleware;

    use Closure;
    use Illuminate\Support\Facades\Session;

    class SessionAuth
    {
        public function handle($request, Closure $next)
        {
            if (!Session::has('user')) {
                return redirect()->route('login')->withErrors(['Please log in first.']);
            }
            return $next($request);
        }
    }
?>
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Session;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */

    public function handle($request, Closure $next, $guard = null)
    {
        if(Auth::guard($guard)->check()) {
            if($request->ajax() || $request->wantsJson()){
                return response('Unauthorized.', 401);
            }else{
                if(Session::has('_previous')){
                    $URL = Session::get('_previous');
                    $oldURL = $URL['url'];
                    Session::put('url', $oldURL);
                    return redirect()->route('user.sign_in');
                }
            }
        }
        return $next($request);
    }
}

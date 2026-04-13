<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if($request->is('api/*')) {
            return route('authentication-failed');
        }
        else if ($request->is('admin/*'))
        {
            $url = \App\CentralLogics\Helpers::get_login_url('admin_login_url');
            return route('login', [$url]);
        }
        else if ($request->is('vendor-panel/*'))
        {
            $url = \App\CentralLogics\Helpers::get_login_url('store_login_url');
            return route('login', [$url]);
        }
        else
        {
            return route('home');
        }
    }
}

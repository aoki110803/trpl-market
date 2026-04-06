<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAcces
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $usertupe1 = null, $usertupe2 = null)
    {
        if (Auth::check()) {
            
            if (Auth::user()->role_user == $usertupe1 || Auth::user()->role_user == $usertupe2 ) {
                return $next($request);
            } else {
                // Redirect ke halaman sesuai role
                switch (Auth::user()->role_user) {
                    case 'admin':
                        return redirect('/indexadmin')->with('error', 'Maaf, Anda tidak memiliki akses ke halaman ini.');
                    case 'user':
                        return redirect('/indexuser')->with('error', 'Maaf, Anda tidak memiliki akses ke halaman ini.');
                    // default:
                    //     return redirect('/')->with('error', 'Akses ditolak.');
                }
            }
        } else {
            return redirect('/login')->with('error', 'Anda harus login terlebih dahulu.');
        }
    }
    }


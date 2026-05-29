<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

  @param \closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse) $next
class AdminMiddleware extends Middleware
{
  
    /**
     * Handle an incoming request.
     *
     
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
         */
    public function handle(Request $request, \Closure $next):Response
    {
        if(!$request->user()->isAdmin()){
            return redirect()->route('articles.index')->with('message','Not Authorized');
        }
        return $next($request);
    }
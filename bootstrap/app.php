<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
        
        //redirects to home when unathorized access error happens
        $exceptions->respond(function (Response $response){
            if($response->getStatusCode() === 403 && request()->header('Sec-Fetch-Mode') === 'navigate'){
                return redirect()->route('home', [], 303)->with('warning', "you don't have permission to access this page");
            }
            return $response;
        });
    })->create();

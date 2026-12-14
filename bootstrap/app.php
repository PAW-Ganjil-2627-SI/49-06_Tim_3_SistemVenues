<<<<<<< HEAD

=======
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
<<<<<<< HEAD
        api: __DIR__.'/../routes/api.php',
=======
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
<<<<<<< HEAD

        // Pendaftaran middleware role
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

=======
        //
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

<?php

use App\Http\Middleware\Admin\RequireAdminPassword;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->append(SecurityHeaders::class);

        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'admin.password.confirm' => RequireAdminPassword::class,
        ]);

        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('backoffice/*') || $request->is('backoffice')) {
                return route('admin.login');
            }

            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn (Request $request) => $request->is('api/*') || $request->expectsJson());

        // Custom error pages: 403, 404, 503 (covers abort(), policies, and maintenance mode)
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            $status = $e->getStatusCode();

            if (! in_array($status, [403, 404, 503], true)) {
                return null; // fall back to default handling
            }

            $view = "partials.errors.{$status}";

            if (! view()->exists($view)) {
                return null;
            }

            return response()->view($view, ['exception' => $e], $status, $e->getHeaders());
        });
    })
    ->create();

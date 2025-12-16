<?php

namespace Modules\Common\Exceptions;

use Throwable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class Handler extends ExceptionHandler
{
    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $exception)
    {
        // 🔹 Handle 403 - Forbidden (Policy or Gate rejection, manual abort(403), etc.)
        if (
            $exception instanceof AuthorizationException ||
            ($exception instanceof HttpExceptionInterface && $exception->getStatusCode() === 403)
        ) {
            // return response()->view('common::errors.403', [], 403);
        }

        // 🔹 Handle 404 - Not Found (Route or Model not found)
        if ($exception instanceof NotFoundHttpException || $exception instanceof ModelNotFoundException) {
            // return response()->view('common::errors.404', [], 404);
        }

        // 🔹 Handle 405 - Method Not Allowed
        if ($exception instanceof MethodNotAllowedHttpException) {
            // return response()->view('common::errors.405', [], 405);
        }

        // 🔹 Handle 419 - CSRF Token Expired (common in forms)
        if ($exception->getCode() === 419 || $exception->getMessage() === 'CSRF token mismatch.') {
            // return response()->view('common::errors.419', [], 419);
        }

        // 🔹 Handle 500 - Internal Server Error (or any other uncaught exceptions)
        if (
            ($exception instanceof HttpExceptionInterface && $exception->getStatusCode() === 500) ||
            !($exception instanceof HttpExceptionInterface)
        ) {
            // return response()->view('common::errors.500', [], 500);
        }

        // 🔹 Fallback to default Laravel handler
        return parent::render($request, $exception);
    }
}

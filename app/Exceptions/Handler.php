<?php

namespace App\Exceptions;

use App\Traits\ApiResponses;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * Turns every API exception into the standard error format:
 *
 * {"errors": [{"status": 422, "message": "...", "source": "..."}]}
 */
class Handler
{
    use ApiResponses;

    /**
     * Exception class => method that builds the error list.
     *
     * @var array<class-string<Throwable>, string>
     */
    protected array $handlers = [
        ValidationException::class => 'handleValidation',
        ModelNotFoundException::class => 'handleModelNotFound',
        NotFoundHttpException::class => 'handleNotFound',
        AuthenticationException::class => 'handleAuthentication',
    ];

    /**
     * Render an exception thrown during an API request.
     */
    public function render(Throwable $exception, Request $request): JsonResponse
    {
        // Laravel wraps ModelNotFoundException in a NotFoundHttpException.
        if ($exception->getPrevious() instanceof ModelNotFoundException) {
            $exception = $exception->getPrevious();
        }

        foreach ($this->handlers as $class => $method) {
            if ($exception instanceof $class) {
                return $this->error($this->{$method}($exception, $request));
            }
        }

        return $this->error($this->handleGeneric($exception));
    }

    /**
     * 422 - One error object per invalid field message.
     *
     * @return list<array{status: int, message: string, source: string}>
     */
    protected function handleValidation(ValidationException $exception): array
    {
        $errors = [];

        foreach ($exception->errors() as $field => $messages) {
            foreach ($messages as $message) {
                $errors[] = [
                    'status' => 422,
                    'message' => $message,
                    'source' => $field,
                ];
            }
        }

        return $errors;
    }

    /**
     * 404 - A route model or findOrFail() lookup found nothing.
     *
     * @return list<array{status: int, message: string, source: string}>
     */
    protected function handleModelNotFound(ModelNotFoundException $exception): array
    {
        return [[
            'status' => 404,
            'message' => 'The requested '.strtolower(class_basename($exception->getModel())).' was not found.',
            'source' => $exception->getModel(),
        ]];
    }

    /**
     * 404 - The URL does not match any route.
     *
     * @return list<array{status: int, message: string, source: string}>
     */
    protected function handleNotFound(NotFoundHttpException $exception, Request $request): array
    {
        return [[
            'status' => 404,
            'message' => 'Not found.',
            'source' => $request->url(),
        ]];
    }

    /**
     * 401 - Missing, invalid or expired token.
     *
     * @return list<array{status: int, message: string, source: string}>
     */
    protected function handleAuthentication(AuthenticationException $exception): array
    {
        return [[
            'status' => 401,
            'message' => 'Unauthenticated.',
            'source' => '',
        ]];
    }

    /**
     * Anything else: status from the exception (e.g. 403, 405) or 500.
     *
     * File and line are only shown when APP_DEBUG is true.
     *
     * @return list<array{status: int, message: string, source: string}>
     */
    protected function handleGeneric(Throwable $exception): array
    {
        $status = $exception instanceof HttpExceptionInterface
            ? $exception->getStatusCode()
            : 500;

        $message = $exception->getMessage();

        if ($status === 500 && ! config('app.debug')) {
            $message = 'Server error.';
        }

        return [[
            'status' => $status,
            'message' => $message !== '' ? $message : class_basename($exception),
            'source' => config('app.debug')
                ? $exception->getFile().':'.$exception->getLine()
                : '',
        ]];
    }
}

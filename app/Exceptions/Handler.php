<?php

namespace App\Exceptions;

use App\Cart;
use App\MenuSite;
use App\Option;
use App\Page;
use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that should not be reported.
     *
     * @var array
     */
    protected $dontReport = [
        \Illuminate\Auth\AuthenticationException::class,
        \Illuminate\Auth\Access\AuthorizationException::class,
        \Symfony\Component\HttpKernel\Exception\HttpException::class,
        \Illuminate\Database\Eloquent\ModelNotFoundException::class,
        \Illuminate\Session\TokenMismatchException::class,
        \Illuminate\Validation\ValidationException::class,
    ];

    public $options;
    protected $profile;
    /**
     * Report or log an exception.
     *
     * This is a great spot to send exceptions to Sentry, Bugsnag, etc.
     *
     * @param  \Exception  $exception
     * @return void
     */
    public function report(\Throwable $exception)
    {
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Exception  $exception
     * @return \Illuminate\Http\Response
     */
    public function render($request, \Throwable $exception)
    {
        if ($exception instanceof BaseException) {
            return response()->view('errors.error', compact('exception'), $exception->getStatusCode());
        }

        if ($exception instanceof ModelNotFoundException && in_array($request->route()->getName(), ['catalogue.index', 'catalogue.search', 'item.index'])) {
            abort(301);
        }

        if (!$request->ajax() && $this->isHttpException($exception)) {
            switch ($exception->getStatusCode()) {
                case 404:
                    return redirect(route('exceptions.not-found'));
                    // if (isMe())
                    // logger(sprintf('Handler.php 404 %d - %s', $exception->getCode(), $exception->getMessage()));
                    //                   return redirect('/pages/error');
                    break;
                    // internal error
                case 500:
                    // logger(sprintf('Handler.php 500 %d - %s', $exception->getCode(), $exception->getMessage()));
                    //                    return \Response::view('errors.500', array(), 500);
                    break;
                    // case 599:
                    //     return response()->view('errors.error', array(), 500);
                    //     break;

                default:
                    // logger(sprintf('Handler.php default %d - %s', $exception->getCode(), $exception->getMessage()));
                    //                    return $this->renderHttpException($exception);
                    break;
            }
        }
        // return redirect('/pages/error');


        return parent::render($request, $exception);
    }

    /**
     * Convert an authentication exception into an unauthenticated response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Illuminate\Auth\AuthenticationException  $exception
     * @return \Illuminate\Http\Response
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson()) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        return redirect()->guest('login');
    }
}

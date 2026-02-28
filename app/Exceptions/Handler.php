<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     *
     * @param  \Throwable  $exception
     * @return void
     *
     * @throws \Exception
     */
    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $exception)
    {
        // Verifica si la excepción es de tipo Error
        if ($exception instanceof \Error) {
            // Puedes devolver una respuesta personalizada
            return response()->view('errors.custom', [], 500);
        }

        // Accede al código de estado HTTP de la excepción
        $statusCode = method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 500;
        //dd($statusCode);
        //return response()->view('errors.custom');

        // switch ($statusCode)
        // {
        //         case 403:
        //             return response()->view('errors.403');
        //             break;
        //         case 404:
        //             return response()->view('errors.404');
        //             break;
        //         case 419:
        //             return response()->view('errors.419');
        //             break;
        //         case 500:
        //             return response()->view('errors.404');
        //             break;

        // }
        
        return parent::render($request, $exception);
    }
}

<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Session\TokenMismatchException; // Tambahkan ini
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Tambahkan bagian ini untuk menangani TokenMismatchException (error 419)
        $this->renderable(function (TokenMismatchException $e, $request) {
            // Redirect pengguna ke halaman login dengan pesan error
            return redirect()->route('login')->with('error', 'Sesi Anda telah berakhir. Silakan login kembali.');
            // Atau jika Anda ingin ke halaman beranda:
            // return redirect()->route('home')->with('error', 'Sesi Anda telah berakhir. Silakan coba lagi.');
        });
    }
}

<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

/**
 * Kesalahan aturan bisnis booking/pembayaran (jadwal bentrok, di luar jam
 * layanan, status tidak valid, dsb.). Otomatis dirender sebagai JSON.
 */
class BookingException extends RuntimeException
{
    public function __construct(string $message, private int $httpStatus = 422)
    {
        parent::__construct($message);
    }

    public function status(): int
    {
        return $this->httpStatus;
    }

    /** Kesalahan bisnis normal: tidak perlu memenuhi log error. */
    public function report(): bool
    {
        return true;
    }

    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], $this->httpStatus);
    }
}

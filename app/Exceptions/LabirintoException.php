<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LabirintoException extends Exception
{
    public function __construct(
        public readonly int $status,
        public readonly string $erro,
        public readonly array $extra = [],
    ) {
        parent::__construct($erro);
    }

    public function render(Request $request): JsonResponse
    {
        return response()->json(['erro' => $this->erro, ...$this->extra], $this->status);
    }
}

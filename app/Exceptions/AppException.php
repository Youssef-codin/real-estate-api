<?php

namespace App\Exceptions;

use Exception;

class AppException extends Exception
{
    public function __construct(
        string $message = 'Something went wrong',
        protected int $status = 400,
        protected mixed $errors = null
    ) {
        parent::__construct($message);
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getErrors(): mixed
    {
        return $this->errors;
    }
}

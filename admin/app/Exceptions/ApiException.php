<?php

namespace App\Exceptions;

use Exception;

class ApiException extends Exception
{
    public int $status;

    /** @var array<string, array<int, string>> */
    public array $errors;

    public function __construct(string $message, int $status = 400, array $errors = [])
    {
        parent::__construct($message);
        $this->status = $status;
        $this->errors = $errors;
    }

    public function isUnauthorized(): bool
    {
        return $this->status === 401;
    }

    /**
     * Flatten validation errors into a single list of messages.
     *
     * @return array<int, string>
     */
    public function flatErrors(): array
    {
        $messages = [];
        foreach ($this->errors as $fieldErrors) {
            foreach ((array) $fieldErrors as $msg) {
                $messages[] = $msg;
            }
        }

        return $messages;
    }
}

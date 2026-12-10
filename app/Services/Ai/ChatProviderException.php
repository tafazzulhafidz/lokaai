<?php

namespace App\Services\Ai;

use RuntimeException;

class ChatProviderException extends RuntimeException
{
    public function __construct(public readonly string $userMessage, string $reason = '')
    {
        parent::__construct($reason);
    }
}

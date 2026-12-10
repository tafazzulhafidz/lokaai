<?php

namespace App\Services\Ai;

interface ChatProvider
{
    /** @param array<int, array{role:string, content:string}> $messages */
    public function complete(array $messages): string;
}

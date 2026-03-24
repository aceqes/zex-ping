<?php

namespace App\Services;

use App\Models\Ping;

class PingService
{
    public function store(array $data): Ping
    {
        return Ping::create($data);
    }
}
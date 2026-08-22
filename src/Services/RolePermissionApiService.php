<?php

namespace App\Services;

class RolePermissionApiService
{
    public function __construct(
        private readonly array $config = []
    ) {}

    public function process(array $payload): array
    {
        return [
            'status' => 'success',
            'timestamp' => time(),
            'data' => $payload,
            'message' => 'Processed successfully by RolePermissionApiService'
        ];
    }

    public function healthCheck(): bool
    {
        return true;
    }
}

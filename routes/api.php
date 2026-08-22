<?php

/**
 * API Routes Definition for laravel-role-permission-api
 */

return [
    'GET /api/v1/health' => ['App\Controllers\ApiController', 'health'],
    'GET /api/v1/role-permission-api' => ['App\Controllers\\RolePermissionApiController', 'index'],
    'POST /api/v1/role-permission-api' => ['App\Controllers\\RolePermissionApiController', 'store'],
    'GET /api/v1/role-permission-api/{id}' => ['App\Controllers\\RolePermissionApiController', 'show'],
    'DELETE /api/v1/role-permission-api/{id}' => ['App\Controllers\\RolePermissionApiController', 'destroy']
];
<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\\RolePermissionApiController;

echo "========================================\n";
echo " Laravel Dynamic RBAC & Permission System CLI Engine\n";
echo "========================================\n\n";

$controller = new RolePermissionApiController();
$status = $controller->status();

echo "Service: " . $status['service'] . "\n";
echo "Version: " . $status['version'] . "\n";
echo "Status:  " . $status['status'] . "\n\n";
echo "System Ready.\n";

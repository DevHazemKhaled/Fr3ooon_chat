<?php
// Proxy to action_wall.php (avoids direct HTTP access issues on free hosts)
$action = __DIR__ . '/../system/action/action_wall.php';
if (!file_exists($action)) {
    header('Content-Type: application/json');
    echo json_encode(['code' => 0, 'error' => 'wall_action_missing']);
    exit;
}
require $action;

<?php
// Proxy to action_news.php
$action = __DIR__ . '/../system/action/action_news.php';
if (!file_exists($action)) {
    header('Content-Type: application/json');
    echo json_encode(['code' => 0, 'error' => 'news_action_missing']);
    exit;
}
require $action;

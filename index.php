<?php

require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/app/Controllers/AuthController.php';
require_once __DIR__ . '/app/Controllers/AgentController.php';
require_once __DIR__ . '/app/Controllers/ApiController.php';

$route = $_GET['route'] ?? 'dashboard';

$authController = new AuthController();
$agentController = new AgentController();
$apiController = new ApiController();

switch ($route) {
    case 'login':
        $authController->login();
        break;
    case 'register':
        $authController->register();
        break;
    case 'logout':
        $authController->logout();
        break;
    case 'dashboard':
        $agentController->dashboard();
        break;
    case 'profile':
        $agentController->profile();
        break;
    case 'available':
        $agentController->available();
        break;
    case 'accept_delivery':
        $agentController->acceptDelivery();
        break;
    case 'decline_delivery':
        $agentController->declineDelivery();
        break;
    case 'current':
        $agentController->current();
        break;
    case 'history':
        $agentController->history();
        break;
    case 'earnings':
        $agentController->earnings();
        break;
    case 'stats':
        $agentController->stats();
        break;
    case 'api_toggle_online':
        $apiController->toggleOnline();
        break;
    case 'api_check_assignments':
        $apiController->checkAssignments();
        break;
    case 'api_update_delivery_status':
        $apiController->updateDeliveryStatus();
        break;
    case 'api_customer_order_status':
        $apiController->customerOrderStatus();
        break;
    default:
        http_response_code(404);
        echo 'Page not found';
}


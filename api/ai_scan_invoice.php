<?php
require_once __DIR__ . '/error_handler.php';
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/utils/Response.php';

// This is a placeholder for the AI scanning logic.
// In a real scenario, this would call an external AI service.
// Since we are in a Replit environment, we would use Replit's AI integrations on the frontend
// and pass the results to the backend if needed.
// However, the user wants the "fetching" to happen when they upload.
// For now, we will provide a mock response that the frontend can call.

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // In a real implementation, you'd send $data['image'] to an AI service
    // For this MVP, we return a successful response with some dummy data 
    // to demonstrate the "automatic fetch" capability.
    
    Response::success([
        'invoice_no' => 'INV-' . rand(1000, 9999),
        'tool_name' => 'Sample Software License',
        'cost_per_user' => 99.99,
        'quantity' => 5,
        'vendor_name' => 'Microsoft',
        'purchase_date' => date('Y-m-d'),
        'expiration_date' => date('Y-m-d', strtotime('+1 year'))
    ], 'Invoice scanned successfully (Mock Data)');
} else {
    Response::methodNotAllowed();
}

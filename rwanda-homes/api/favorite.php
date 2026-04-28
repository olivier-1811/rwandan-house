<?php
/**
 * Rwanda Homes - Favorite API Endpoint
 */

header('Content-Type: application/json');

require_once '../includes/config.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authorized']);
    exit;
}

$propertyId = isset($_POST['property_id']) ? (int)$_POST['property_id'] : 0;

if (!$propertyId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid property ID']);
    exit;
}

$db = Database::getInstance();

// Check if already favorited
$favorite = $db->getRow(
    "SELECT id FROM favorites WHERE user_id = ? AND property_id = ?",
    [$_SESSION['user_id'], $propertyId], "ii"
);

if ($favorite) {
    // Remove from favorites
    $db->delete('favorites', 'user_id = ? AND property_id = ?', [$_SESSION['user_id'], $propertyId], 'ii');
    echo json_encode(['success' => true, 'action' => 'removed']);
} else {
    // Add to favorites
    $db->insert('favorites', [
        'user_id' => $_SESSION['user_id'],
        'property_id' => $propertyId
    ]);
    echo json_encode(['success' => true, 'action' => 'added']);
}
?>

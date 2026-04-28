<?php
/**
 * Rwanda Homes - Delete Property
 */

require_once '../includes/config.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$db = Database::getInstance();
$propertyId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get property
$property = $db->getRow("SELECT * FROM properties WHERE id = ?", [$propertyId], "i");

if (!$property || !canEditProperty($propertyId)) {
    redirect('dashboard.php');
}

// Delete property images
$images = $db->getRows("SELECT image_path FROM property_images WHERE property_id = ?", [$propertyId], "i");
foreach ($images as $image) {
    deletePropertyImage($image['image_path']);
}

// Delete property
$db->delete('properties', 'id = ?', [$propertyId], 'i');

// Log action
logAdminAction($_SESSION['user_id'], 'delete_property', 'property', $propertyId, "Deleted property: " . $property['title']);

setFlash('success', 'Property deleted successfully!');
redirect('dashboard.php');
?>

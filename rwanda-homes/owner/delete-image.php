<?php
/**
 * Rwanda Homes - Delete Image
 */

require_once '../includes/config.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$db = Database::getInstance();
$imageId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$propertyId = isset($_GET['property_id']) ? (int)$_GET['property_id'] : 0;

// Get image
$image = $db->getRow("SELECT * FROM property_images WHERE id = ?", [$imageId], "i");

if (!$image || !canEditProperty($propertyId)) {
    redirect('dashboard.php');
}

// Delete file
deletePropertyImage($image['image_path']);

// Delete record
$db->delete('property_images', 'id = ?', [$imageId], 'i');

setFlash('success', 'Image deleted successfully!');
redirect('edit-property.php?id=' . $propertyId);
?>

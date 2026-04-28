<?php
/**
 * Rwanda Homes - Delete Inquiry
 */

require_once '../includes/config.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$db = Database::getInstance();
$contactId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$db->delete('contacts', 'id = ?', [$contactId], 'i');
logAdminAction($_SESSION['user_id'], 'delete_inquiry', 'contact', $contactId, "Deleted contact");

setFlash('success', 'Inquiry deleted successfully!');
redirect('manage-inquiries.php');
?>

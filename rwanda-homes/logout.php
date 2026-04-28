<?php
/**
 * Rwanda Homes - Logout
 */

require_once 'includes/config.php';

session_destroy();
setcookie('remember_user', '', time() - 3600, '/');

redirect('index.php');
?>

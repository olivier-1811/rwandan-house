<?php
/**
 * Rwanda Homes - Utility Functions
 */

/**
 * Get database connection
 */
function getDB() {
    return Database::getInstance()->getConnection();
}

/**
 * Sanitize user input
 */
function sanitize($input) {
    $db = Database::getInstance()->getConnection();
    return $db->real_escape_string(strip_tags(trim($input)));
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check user role
 */
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isOwner() {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'owner';
}

/**
 * Get current user
 */
function getCurrentUser() {
    if (isLoggedIn()) {
        $db = Database::getInstance();
        return $db->getRow("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']], "i");
    }
    return null;
}

/**
 * Redirect user
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Check if property exists and user is owner
 */
function canEditProperty($propertyId, $userId = null) {
    if ($userId === null) {
        $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    }
    
    if (!$userId) return false;
    
    $db = Database::getInstance();
    $property = $db->getRow("SELECT owner_id FROM properties WHERE id = ?", [$propertyId], "i");
    
    return $property && ($property['owner_id'] == $userId || isAdmin());
}

/**
 * Format price
 */
function formatPrice($price) {
    return '₨ ' . number_format($price, 0);
}

/**
 * Format date
 */
function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

/**
 * Generate slug from title
 */
function generateSlug($title) {
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

/**
 * Upload property image
 */
function uploadPropertyImage($file) {
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error'];
    }

    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds maximum limit'];
    }

    // Check file extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }

    // Create upload directory if it doesn't exist
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    // Generate unique filename
    $filename = uniqid() . '_' . time() . '.' . $ext;
    $filepath = UPLOAD_DIR . $filename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename];
    }

    return ['success' => false, 'message' => 'Failed to upload file'];
}

/**
 * Delete property image file
 */
function deletePropertyImage($filename) {
    $filepath = UPLOAD_DIR . $filename;
    if (file_exists($filepath)) {
        unlink($filepath);
        return true;
    }
    return false;
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Hash password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate CSRF token
 */
function generateToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get flash message
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Display flash message
 */
function displayFlash() {
    $flash = getFlash();
    if ($flash) {
        $alertClass = $flash['type'] === 'success' ? 'alert-success' : 'alert-danger';
        echo '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">' . $flash['message'];
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

/**
 * Paginate results
 */
function paginate($sql, $params = [], $types = "", $page = 1, $perPage = 12) {
    $db = Database::getInstance();
    
    // Count total records
    $countSql = "SELECT COUNT(*) as total FROM ($sql) as count_table";
    $total = $db->getRow($countSql, $params, $types);
    $totalRecords = $total['total'];
    
    // Calculate pagination
    $totalPages = ceil($totalRecords / $perPage);
    $offset = ($page - 1) * $perPage;
    
    // Add limit to query
    $sql .= " LIMIT ?, ?";
    $params[] = $offset;
    $params[] = $perPage;
    $types .= "ii";
    
    // Get data
    $data = $db->getRows($sql, $params, $types);
    
    return [
        'data' => $data,
        'page' => $page,
        'perPage' => $perPage,
        'totalPages' => $totalPages,
        'totalRecords' => $totalRecords
    ];
}

/**
 * Get property statistics
 */
function getPropertyStats() {
    $db = Database::getInstance();
    
    return [
        'total' => $db->count('properties'),
        'for_rent' => $db->count('properties', "status = ?", ['For Rent'], "s"),
        'for_sale' => $db->count('properties', "status = ?", ['For Sale'], "s"),
        'featured' => $db->count('properties', "featured = ?", [1], "i"),
        'total_users' => $db->count('users'),
        'owners' => $db->count('users', "role = ?", ['owner'], "s"),
        'total_contacts' => $db->count('contacts')
    ];
}

/**
 * Get user properties
 */
function getUserProperties($userId, $page = 1, $perPage = 10) {
    $sql = "SELECT * FROM properties WHERE owner_id = ? ORDER BY created_at DESC";
    $params = [$userId];
    $types = "i";
    
    return paginate($sql, $params, $types, $page, $perPage);
}

/**
 * Log admin action
 */
function logAdminAction($adminId, $action, $targetType, $targetId, $details = "") {
    $db = Database::getInstance();
    $db->insert('admin_logs', [
        'admin_id' => $adminId,
        'action' => $action,
        'target_type' => $targetType,
        'target_id' => $targetId,
        'details' => $details
    ]);
}

/**
 * Get Rwanda districts (sample data)
 */
function getRwandaDistricts() {
    return [
        'Kigali',
        'Gasabo',
        'Nyarugenge',
        'Rwamagana',
        'Bugesera',
        'Kamonyi',
        'Ruhango',
        'Muhanga',
        'Gitarama',
        'Kayonza',
        'Ngoma',
        'Rusizi',
        'Rubavu',
        'Huye',
        'Gisagara',
        'Nyanza',
        'Nyamagabe',
        'Burundi District',
        'Rutsiro',
        'Ruware District',
        'Rubanda',
        'Nyamasheke',
        'Rustengo'
    ];
}

/**
 * Calculate property statistics by type
 */
function getPropertyStatsByType() {
    $db = Database::getInstance();
    $types = ['House', 'Apartment', 'Land', 'Office'];
    $stats = [];
    
    foreach ($types as $type) {
        $stats[$type] = $db->count('properties', "property_type = ?", [$type], "s");
    }
    
    return $stats;
}

/**
 * Escape output
 */
function escape($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>

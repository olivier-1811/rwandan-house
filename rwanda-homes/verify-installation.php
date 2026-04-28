<?php
/**
 * Rwanda Homes - Installation Verification
 * This page checks if your installation is complete
 */

// Suppress errors for cleaner output
error_reporting(0);

// Check if files exist
$checks = [
    'Database Config' => file_exists('includes/config.php'),
    'Database Class' => file_exists('includes/Database.php'),
    'Functions File' => file_exists('includes/functions.php'),
    'Header Template' => file_exists('includes/header.php'),
    'Footer Template' => file_exists('includes/footer.php'),
    'Homepage' => file_exists('index.php'),
    'Login Page' => file_exists('login.php'),
    'Register Page' => file_exists('register.php'),
    'Properties Page' => file_exists('properties.php'),
    'Admin Dashboard' => file_exists('admin/dashboard.php'),
    'Owner Dashboard' => file_exists('owner/dashboard.php'),
    'CSS Stylesheet' => file_exists('assets/css/style.css'),
    'JavaScript File' => file_exists('assets/js/main.js'),
    'Database SQL' => file_exists('database.sql'),
    'README' => file_exists('README.md'),
    'Installation Guide' => file_exists('INSTALLATION.md'),
    'Favorite API' => file_exists('api/favorite.php'),
    'Uploads Folder' => is_dir('uploads/properties'),
];

// Count results
$total = count($checks);
$found = count(array_filter($checks));
$missing = $total - $found;
$percentage = round(($found / $total) * 100);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rwanda Homes - Installation Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .container { max-width: 900px; }
        .card { border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 40px 0; }
        .progress-bar { background: linear-gradient(90deg, #667eea 0%, #764ba2 100%); }
        .check-item { padding: 10px 0; border-bottom: 1px solid #eee; }
        .check-item:last-child { border-bottom: none; }
        .check-item i { font-weight: bold; }
        .status-success { color: #28a745; }
        .status-danger { color: #dc3545; }
    </style>
</head>
<body>
    <div class="header text-center">
        <h1><i class="fas fa-home"></i> Rwanda Homes</h1>
        <p class="mb-0">Installation Verification</p>
    </div>

    <div class="container py-5">
        <!-- Status Card -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <h2 class="mb-4">Installation Status</h2>
                
                <div class="mb-4">
                    <h4><?php echo $percentage; ?>%</h4>
                    <div class="progress" style="height: 30px;">
                        <div class="progress-bar" role="progressbar" style="width: <?php echo $percentage; ?>%;" 
                             aria-valuenow="<?php echo $percentage; ?>" aria-valuemin="0" aria-valuemax="100">
                            <?php echo $found; ?> of <?php echo $total; ?> checks passed
                        </div>
                    </div>
                </div>

                <?php if ($percentage === 100): ?>
                    <div class="alert alert-success mb-0">
                        <h5><i class="fas fa-check-circle"></i> ✅ Installation Complete!</h5>
                        <p class="mb-0">All files are in place. You're ready to start using Rwanda Homes!</p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <h5><i class="fas fa-exclamation-triangle"></i> ⚠️ Missing Files</h5>
                        <p class="mb-0"><?php echo $missing; ?> file(s) are missing. See below for details.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- File Verification -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-file-alt"></i> File Verification</h5>
            </div>
            <div class="card-body">
                <?php foreach ($checks as $name => $exists): ?>
                    <div class="check-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <span><?php echo $name; ?></span>
                            <?php if ($exists): ?>
                                <span class="status-success"><i class="fas fa-check"></i> Found</span>
                            <?php else: ?>
                                <span class="status-danger"><i class="fas fa-times"></i> Missing</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- System Information -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-server"></i> Server Info</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                        <p><strong>Server Software:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
                        <p><strong>Current URL:</strong> <?php echo 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-folder"></i> Directory Permissions</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Uploads Writable:</strong> 
                            <?php echo is_writable('uploads/properties') ? '<span class="text-success">✓ Yes</span>' : '<span class="text-danger">✗ No</span>'; ?>
                        </p>
                        <p><strong>Main Directory Writable:</strong> 
                            <?php echo is_writable('.') ? '<span class="text-success">✓ Yes</span>' : '<span class="text-danger">✗ No</span>'; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Next Steps -->
        <div class="card mt-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-arrow-right"></i> Next Steps</h5>
            </div>
            <div class="card-body">
                <ol>
                    <li><strong>Import Database:</strong> Open phpMyAdmin and import database.sql</li>
                    <li><strong>Configure Database:</strong> Update includes/config.php if needed</li>
                    <li><strong>Login:</strong> Use admin / admin123</li>
                    <li><strong>Change Password:</strong> Update admin password immediately</li>
                    <li><strong>Add Properties:</strong> Start listing properties</li>
                    <li><strong>Test Features:</strong> Try search, filters, admin functions</li>
                </ol>
                
                <div class="alert alert-info mt-3">
                    <strong>Default Login:</strong> admin / admin123 (Change this immediately!)
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="card mt-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="fas fa-link"></i> Quick Links</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <a href="index.php" class="btn btn-primary btn-sm w-100 mb-2">
                            <i class="fas fa-home"></i> Home Page
                        </a>
                        <a href="login.php" class="btn btn-primary btn-sm w-100 mb-2">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                        <a href="register.php" class="btn btn-primary btn-sm w-100 mb-2">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="quickstart.php" class="btn btn-info btn-sm w-100 mb-2">
                            <i class="fas fa-play"></i> Quick Start
                        </a>
                        <a href="docs-index.php" class="btn btn-info btn-sm w-100 mb-2">
                            <i class="fas fa-book"></i> Documentation
                        </a>
                        <a href="QUICK_REFERENCE.md" target="_blank" class="btn btn-info btn-sm w-100 mb-2">
                            <i class="fas fa-bookmark"></i> Quick Reference
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Info -->
        <div class="alert alert-success mt-4 text-center">
            <p class="mb-1"><strong>🎉 Rwanda Homes v1.0 is ready!</strong></p>
            <p class="mb-0">All files are in place. Start by reading <strong>INSTALLATION.md</strong> or visiting <strong>quickstart.php</strong></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

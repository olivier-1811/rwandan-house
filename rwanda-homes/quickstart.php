<?php
/**
 * Rwanda Homes - Quick Start Guide
 * This file can be accessed to verify the installation is working
 */

require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rwanda Homes - Quick Start</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h1 class="mb-0">🏠 Rwanda Homes - Installation Verified!</h1>
                    </div>
                    <div class="card-body p-5">
                        <div class="alert alert-success mb-4">
                            <i class="fas fa-check-circle"></i> 
                            Your installation appears to be working correctly!
                        </div>

                        <h2 class="mb-4">Quick Start Guide</h2>

                        <div class="accordion mb-4" id="quickStart">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#step1">
                                        Step 1: Login to Admin Account
                                    </button>
                                </h2>
                                <div id="step1" class="accordion-collapse collapse show" data-bs-parent="#quickStart">
                                    <div class="accordion-body">
                                        <p><strong>Default Admin Credentials:</strong></p>
                                        <ul>
                                            <li>Username: <code>admin</code></li>
                                            <li>Password: <code>admin123</code></li>
                                        </ul>
                                        <p><a href="login.php" class="btn btn-primary">Go to Login Page</a></p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step2">
                                        Step 2: Change Admin Password (Important!)
                                    </button>
                                </h2>
                                <div id="step2" class="accordion-collapse collapse" data-bs-parent="#quickStart">
                                    <div class="accordion-body">
                                        <ol>
                                            <li>Login with admin credentials above</li>
                                            <li>Open phpMyAdmin at: http://localhost/phpmyadmin/</li>
                                            <li>Select <code>rwanda_homes</code> database</li>
                                            <li>Edit the admin user's password</li>
                                            <li>Use a strong password</li>
                                        </ol>
                                        <p class="text-muted"><small>Tip: Use `password_hash('yourpassword', PASSWORD_BCRYPT)` in PHP</small></p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step3">
                                        Step 3: Add Test Property Listings
                                    </button>
                                </h2>
                                <div id="step3" class="accordion-collapse collapse" data-bs-parent="#quickStart">
                                    <div class="accordion-body">
                                        <ol>
                                            <li>Login as admin</li>
                                            <li>Go to Admin Dashboard</li>
                                            <li>Click "Manage Properties"</li>
                                            <li>Or register as property owner and add properties</li>
                                            <li>Upload property images</li>
                                            <li>Verify properties appear on home page</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step4">
                                        Step 4: Test User Roles
                                    </button>
                                </h2>
                                <div id="step4" class="accordion-collapse collapse" data-bs-parent="#quickStart">
                                    <div class="accordion-body">
                                        <ol>
                                            <li><strong>Visitor:</strong>
                                                <ul>
                                                    <li>Register with "Browse properties" role</li>
                                                    <li>Browse properties on home page</li>
                                                    <li>Use search filters</li>
                                                    <li>Add to favorites</li>
                                                </ul>
                                            </li>
                                            <li><strong>Owner:</strong>
                                                <ul>
                                                    <li>Register with "List properties" role</li>
                                                    <li>Go to dashboard</li>
                                                    <li>Add, edit, delete properties</li>
                                                    <li>Manage images</li>
                                                </ul>
                                            </li>
                                            <li><strong>Admin:</strong>
                                                <ul>
                                                    <li>Already have admin account</li>
                                                    <li>Manage all properties and users</li>
                                                    <li>View inquiries and statistics</li>
                                                </ul>
                                            </li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h2 class="mb-4">System Information</h2>
                        <div class="table-responsive">
                            <table class="table">
                                <tr>
                                    <td><strong>PHP Version:</strong></td>
                                    <td><?php echo phpversion(); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Server Software:</strong></td>
                                    <td><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Site URL:</strong></td>
                                    <td><?php echo SITE_URL; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Upload Directory:</strong></td>
                                    <td><?php echo file_exists(UPLOAD_DIR) ? '✓ Exists' : '✗ Missing'; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Uploads Writable:</strong></td>
                                    <td><?php echo is_writable(UPLOAD_DIR) ? '✓ Yes' : '✗ No'; ?></td>
                                </tr>
                            </table>
                        </div>

                        <h2 class="mb-4 mt-5">Important Links</h2>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">📚 Documentation</h5>
                                        <p class="card-text">Read comprehensive documentation</p>
                                        <a href="README.md" class="btn btn-sm btn-outline-primary">README.md</a>
                                        <a href="DOCUMENTATION.md" class="btn btn-sm btn-outline-primary">Full Docs</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">📖 Installation Guide</h5>
                                        <p class="card-text">Step-by-step setup instructions</p>
                                        <a href="INSTALLATION.md" class="btn btn-sm btn-outline-primary">Installation</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h2 class="mb-4 mt-5">Available Pages</h2>
                        <ul class="list-group">
                            <li class="list-group-item"><a href="index.php">Home Page</a></li>
                            <li class="list-group-item"><a href="properties.php">Browse Properties</a></li>
                            <li class="list-group-item"><a href="register.php">Register Account</a></li>
                            <li class="list-group-item"><a href="login.php">Login</a></li>
                            <li class="list-group-item"><a href="about.php">About Page</a></li>
                            <li class="list-group-item"><a href="contact.php">Contact Page</a></li>
                        </ul>

                        <div class="alert alert-warning mt-5 mb-0">
                            <strong>⚠️ Security Reminder:</strong> 
                            This quick start file and default credentials are for initial setup only. 
                            Delete this file and change the admin password before going live!
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

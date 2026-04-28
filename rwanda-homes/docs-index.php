<?php
/**
 * Rwanda Homes - Documentation Index
 * Central hub for all documentation
 */
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rwanda Homes - Documentation Index</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-home"></i> Rwanda Homes
            </a>
            <span class="navbar-text text-white ms-auto">Documentation Index</span>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-8">
                <h1 class="mb-4">Rwanda Homes Documentation Hub</h1>
                <div class="alert alert-success">
                    <strong>✅ Installation Complete!</strong> Welcome to Rwanda Homes. Browse the documentation below to get started.
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Getting Started Column -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-rocket"></i> Getting Started</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="quickstart.php" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-play"></i> Quick Start Guide</h6>
                                <small class="text-muted">5-minute setup verification</small>
                            </a>
                            <a href="QUICK_REFERENCE.md" target="_blank" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-bookmark"></i> Quick Reference</h6>
                                <small class="text-muted">Common tasks and links</small>
                            </a>
                            <a href="INSTALLATION.md" target="_blank" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-wrench"></i> Installation Guide</h6>
                                <small class="text-muted">Step-by-step setup instructions</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documentation Column -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-book"></i> Documentation</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="README.md" target="_blank" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-file-alt"></i> README</h6>
                                <small class="text-muted">Project overview and features</small>
                            </a>
                            <a href="DOCUMENTATION.md" target="_blank" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-file-code"></i> Technical Docs</h6>
                                <small class="text-muted">Complete technical reference</small>
                            </a>
                            <a href="PROJECT_SUMMARY.md" target="_blank" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-file-chart-bar"></i> Project Summary</h6>
                                <small class="text-muted">Comprehensive project overview</small>
                            </a>
                            <a href="VERIFICATION.md" target="_blank" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-clipboard-check"></i> Verification</h6>
                                <small class="text-muted">Build verification checklist</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Application Links Column -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-link"></i> Application Links</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="index.php" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-home"></i> Home</h6>
                                <small class="text-muted">Main landing page</small>
                            </a>
                            <a href="login.php" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-sign-in-alt"></i> Login</h6>
                                <small class="text-muted">User login page</small>
                            </a>
                            <a href="register.php" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-user-plus"></i> Register</h6>
                                <small class="text-muted">Create new account</small>
                            </a>
                            <a href="properties.php" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-search"></i> Browse Properties</h6>
                                <small class="text-muted">Search and filter listings</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin & Owner Column -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-lock"></i> Admin & Owner</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info mb-3">
                            <strong>Default Admin:</strong><br>
                            Username: <code>admin</code><br>
                            Password: <code>admin123</code>
                        </div>
                        <div class="list-group">
                            <a href="login.php" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-sign-in-alt"></i> Admin Login</h6>
                                <small class="text-muted">Access admin panel</small>
                            </a>
                            <a href="admin/dashboard.php" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-chart-line"></i> Admin Dashboard</h6>
                                <small class="text-muted">System overview & management</small>
                            </a>
                            <a href="owner/dashboard.php" class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><i class="fas fa-building"></i> Owner Dashboard</h6>
                                <small class="text-muted">Manage your properties</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Features Column -->
            <div class="col-lg-12 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-star"></i> Key Features</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>User Features</h6>
                                <ul>
                                    <li>User registration & login</li>
                                    <li>Profile management</li>
                                    <li>Favorite properties</li>
                                    <li>Property inquiry system</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Owner Features</h6>
                                <ul>
                                    <li>Add property listings</li>
                                    <li>Edit properties</li>
                                    <li>Manage images</li>
                                    <li>View inquiries</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Admin Features</h6>
                                <ul>
                                    <li>Manage all properties</li>
                                    <li>User management</li>
                                    <li>Inquiry tracking</li>
                                    <li>Activity logs</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Search Features</h6>
                                <ul>
                                    <li>Full-text search</li>
                                    <li>Multiple filter options</li>
                                    <li>Price range filter</li>
                                    <li>Location-based search</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Support & Help -->
            <div class="col-lg-12">
                <div class="card shadow bg-light">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-question-circle"></i> Need Help?</h5>
                        <p class="mb-3">Check these resources for assistance:</p>
                        <div class="row">
                            <div class="col-md-4">
                                <strong>🚀 First Time?</strong>
                                <p class="small text-muted">Start with Quick Start Guide</p>
                            </div>
                            <div class="col-md-4">
                                <strong>🔧 Setup Issues?</strong>
                                <p class="small text-muted">See INSTALLATION.md troubleshooting</p>
                            </div>
                            <div class="col-md-4">
                                <strong>📚 Want Details?</strong>
                                <p class="small text-muted">Read DOCUMENTATION.md</p>
                            </div>
                        </div>
                        <div class="alert alert-warning mt-3 mb-0">
                            <strong>⚠️ Important:</strong> 
                            Change the default admin password immediately after first login for security!
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <p class="mb-0">Rwanda Homes v1.0 | &copy; <?php echo date('Y'); ?> | Production Ready</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

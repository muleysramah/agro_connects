<?php
// includes/header.php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Agro Connect - Empowering Small Scale Farmers</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/agoro/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/agoro/index.php">
            <i class="fas fa-seedling me-2"></i>Agro Connect
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/agoro/index.php">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                
                <?php if (isLoggedIn()): ?>
                    
                    <?php if (hasRole('farmer')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/agoro/farmer/dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/agoro/farmer/add_product.php">
                                <i class="fas fa-plus-circle"></i> Add Product
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if (hasRole('buyer')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/agoro/buyer/dashboard.php">
                                <i class="fas fa-shopping-cart"></i> Browse Products
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if (hasRole('admin')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/agoro/admin/dashboard.php">
                                <i class="fas fa-user-shield"></i> Admin Panel
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="/agoro/messages.php">
                            <i class="fas fa-envelope"></i> Messages
                        </a>
                    </li>
                    
                    <!-- User info and logout -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> 
                            <?php echo sanitize($_SESSION['user_name'] ?? 'Account'); ?>
                            <?php if (hasRole('admin')): ?>
                                <span class="badge bg-danger">Admin</span>
                            <?php elseif (hasRole('farmer')): ?>
                                <span class="badge bg-success">Farmer</span>
                            <?php elseif (hasRole('buyer')): ?>
                                <span class="badge bg-info">Buyer</span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="dropdown-item-text">
                                <small class="text-muted">Logged in as:</small><br>
                                <strong><?php echo sanitize($_SESSION['user_name']); ?></strong><br>
                                <small><?php echo sanitize($_SESSION['user_phone']); ?></small>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="/agoro/logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                    
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link btn btn-light text-success px-3 mx-1 rounded" href="/agoro/login.php">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-warning px-3 rounded" href="/agoro/register.php">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-4">
    <?php displayMessage(); ?>
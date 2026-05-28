<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Shop OES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/site.css">
</head>
<body class="page-bg">
<nav class="navbar navbar-dark navbar-glass shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand mb-0"><i class="fas fa-store me-2"></i>Online Shop OES</span>
        <div class="d-flex align-items-center gap-2">
            <span class="text-white-50 small d-none d-md-inline">Hello, <?= htmlspecialchars($user['full_name'] ?: $user['username']) ?></span>
            <a href="logout.php" class="btn btn-sm btn-outline-light"><i class="fas fa-sign-out-alt me-1"></i>Log Out</a>
        </div>
    </div>
</nav>
<div class="container py-5 text-center mb-4">
    <h1 class="display-6 fw-bold hero-title">Online Shop — Order Entry System</h1>
    <p class="hero-sub">Midterm Project in Information Management</p>
   
</div>
<div class="container">
<div class="row g-3">
    <div class="col-6 col-md-3"><div class="card module-card p-3 text-center"><i class="fas fa-users fa-2x text-primary mb-2"></i><h6>Customers</h6><a href="customers/index.php" class="btn btn-sm btn-outline-primary">Open</a></div></div>
    <div class="col-6 col-md-3"><div class="card module-card p-3 text-center"><i class="fas fa-box fa-2x text-success mb-2"></i><h6>Products</h6><a href="products/index.php" class="btn btn-sm btn-outline-success">Open</a></div></div>
    <div class="col-6 col-md-3"><div class="card module-card p-3 text-center"><i class="fas fa-tags fa-2x text-warning mb-2"></i><h6>Categories</h6><a href="categories/index.php" class="btn btn-sm btn-outline-warning">Open</a></div></div>
    <div class="col-6 col-md-3"><div class="card module-card p-3 text-center"><i class="fas fa-truck fa-2x text-danger mb-2"></i><h6>Suppliers</h6><a href="suppliers/index.php" class="btn btn-sm btn-outline-danger">Open</a></div></div>
    <div class="col-6 col-md-3"><div class="card module-card p-3 text-center"><i class="fas fa-warehouse fa-2x text-secondary mb-2"></i><h6>Inventory</h6><a href="inventory/index.php" class="btn btn-sm btn-outline-secondary">Open</a></div></div>
    <div class="col-6 col-md-3"><div class="card module-card p-3 text-center"><i class="fas fa-shopping-cart fa-2x text-dark mb-2"></i><h6>Orders</h6><a href="orders/index.php" class="btn btn-sm btn-outline-dark">Open</a></div></div>
    <div class="col-6 col-md-3"><div class="card module-card p-3 text-center"><i class="fas fa-list fa-2x text-info mb-2"></i><h6>Order Items</h6><a href="order_items/index.php" class="btn btn-sm btn-outline-info">Open</a></div></div>
    <div class="col-6 col-md-3"><div class="card module-card p-3 text-center"><i class="fas fa-credit-card fa-2x text-primary mb-2"></i><h6>Payments</h6><a href="payments/index.php" class="btn btn-sm btn-outline-primary">Open</a></div></div>
</div>

</body></html>




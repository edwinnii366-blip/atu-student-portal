<?php
/**
 * Layout Header
 * Included at the top of every page
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#007bff">
    <meta name="description" content="ATU Student Portal - Offline Progressive Web App">
    
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . APP_NAME : APP_NAME; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
    
    <!-- PWA Manifest -->
    <link rel="manifest" href="<?php echo APP_URL; ?>/manifest.json">
    
    <!-- App Icons -->
    <link rel="icon" type="image/png" sizes="192x192" href="<?php echo APP_URL; ?>/assets/icons/icon-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="<?php echo APP_URL; ?>/assets/icons/icon-512x512.png">
    <link rel="apple-touch-icon" href="<?php echo APP_URL; ?>/assets/icons/icon-192x192.png">
</head>
<body>
    <!-- Navigation -->
    <?php include VIEWS_PATH . 'layouts/nav.php'; ?>
    
    <!-- Main Content -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar (if not on login page) -->
            <?php if (!isset($hideSidebar) || !$hideSidebar): ?>
                <?php if (Auth::isLoggedIn()): ?>
                    <?php include VIEWS_PATH . 'layouts/sidebar.php'; ?>
                <?php endif; ?>
            <?php endif; ?>
            
            <!-- Main area -->
            <main class="col-md-9 ms-sm-auto px-md-4">

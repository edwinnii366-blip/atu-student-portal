<?php
/**
 * 404 Error Page
 */
$pageTitle = 'Page Not Found';
include VIEWS_PATH . 'layouts/header.php';
?>

<div class="container text-center py-5">
    <h1 class="display-1">404</h1>
    <p class="lead">Sorry, the page you're looking for doesn't exist.</p>
    <a href="<?php echo APP_URL; ?>/dashboard" class="btn btn-primary">Go to Dashboard</a>
</div>

<?php include VIEWS_PATH . 'layouts/footer.php'; ?>

<?php
// "Login Failure" page: shown when login_handler.php rejects the credentials
require_once 'includes/init.php';
if (is_logged_in()) { header('Location: private_home.php'); exit; }
if (empty($_SESSION['login_failed'])) { header('Location: login.php'); exit; }   // only reachable via the handler
unset($_SESSION['login_failed']);

$pageTitle = 'Login Failed'; $active = 'login.php';
include 'includes/header.php';
?>

<section id="login-failure">
    <h2>Login Failed</h2>
    <p class="error">Invalid username or password.</p>
    <div class="btn-row">
        <a class="btn" href="login.php">Try Again</a>
        <a class="btn" href="index.php">Back to Welcome Page</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

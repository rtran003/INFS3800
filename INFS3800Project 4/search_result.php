<?php
// "Search Result" page: displays what search_handler.php stored in the session
require 'includes/session_check.php';   // Session check (common)
if (!isset($_SESSION['search'])) { header('Location: search.php'); exit; }
$search = $_SESSION['search'];

$pageTitle = 'Search Result'; $active = 'search.php';
include 'includes/header.php';
?>

<section id="results">
    <h2>Results for "<?= e($search['q']) ?>" <span class="badge">Private</span></h2>
    <?php if (count($search['results']) === 0): ?>
        <p>No matches found.</p>
    <?php else: ?>
        <p><?= count($search['results']) ?> match(es) found.</p>
        <?php foreach ($search['results'] as $r): ?>
            <div class="result">
                <div class="entry-title"><?= e($r['title']) ?></div>
                <div class="entry-subtitle"><?= e($r['category']) ?></div>
                <p><?= e($r['description']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    <div class="btn-row">
        <a class="btn" href="search.php">New Search</a>
        <a class="btn" href="private_home.php">Main Menu</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

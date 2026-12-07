<?php
// "Search Collector": collects the keyword only
require 'includes/session_check.php';   // Session check (common)
$search = isset($_SESSION['search']) ? $_SESSION['search'] : null;   // remembers last keyword

$pageTitle = 'Search'; $active = 'search.php';
include 'includes/header.php';
?>

<section id="search">
    <h2>Search My Portfolio <span class="badge">Private</span></h2>
    <form action="search_handler.php" method="post">
        <label for="q">Keyword (e.g. Python, Power BI, intern)</label>
        <input type="text" id="q" name="q" value="<?= e($search ? $search['q'] : '') ?>" required>
        <button type="submit">Search</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>

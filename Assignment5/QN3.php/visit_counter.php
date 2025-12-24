<?php
session_start();

// Reset counter
if (isset($_GET['reset'])) {
    unset($_SESSION['visit_count']);
    header("Location: visit_counter.php");
    exit();
}

// Initialize or increment counter
if (!isset($_SESSION['visit_count'])) {
    $_SESSION['visit_count'] = 1;
} else {
    $_SESSION['visit_count']++;
}
?>

<h3>Session Visit Counter</h3>
<p>You have visited this page <?php echo $_SESSION['visit_count']; ?> times in this session.</p>

<a href="visit_counter.php?reset=true">Reset Counter</a>

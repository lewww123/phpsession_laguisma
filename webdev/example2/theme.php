<?php
session_start();

if (isset($_GET['set'])) {
    $_SESSION['theme'] = $_GET['set'];
}

$theme = $_SESSION['theme'] ?? "light";
?>

<body style="background: <?php echo $theme === 'dark' ? '#222' : '#fff'; ?>;
             color: <?php echo $theme === 'dark' ? '#ddd' : '#000'; ?>;">
             
<h2>Current Theme: <?php echo ucfirst($theme); ?></h2>

<a href="theme.php?set=light">Light Mode</a><br>
<a href="theme.php?set=dark">Dark Mode</a>

</body>

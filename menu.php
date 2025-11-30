<!DOCTYPE html>
<html>
<head>
    <title>Menu Page</title>
</head>
<body>
<h2>Menu</h2>
<a href="menu.php?page=home">Home</a> |
<a href="menu.php?page=about">About</a> |
<a href="menu.php?page=contact">Contact</a>
<hr>
<?php
$page = $_GET['page'] ?? 'home';
if ($page == 'home') {
    echo "<h3>Welcome to Home Page</h3>";
}
elseif ($page == 'about') {
    echo "<h3>This is the About Page</h3>";
}
elseif ($page == 'contact') {
    echo "<h3>Contact us at: info@example.com</h3>";
}
else {
    echo "<h3>Page Not Found</h3>";
}
?>

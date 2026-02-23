<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body {
    margin: 0;
    height: 100vh;
    display: grid;
    place-items: center;
    background: linear-gradient(135deg, #667eea, #764ba2);
    font-family: Arial, sans-serif;
}

.container {
    background: white;
    padding: 40px;
    border-radius: 12px;
    width: 400px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    text-align: center;
    display: grid;
    gap: 20px;
}

.logout-btn {
    text-decoration: none;
    padding: 10px;
    border-radius: 6px;
    background-color: #e53e3e;
    color: white;
    transition: 0.3s;
}

.logout-btn:hover {
    background-color: #c53030;
}
</style>
</head>
<body>

<div class="container">
<h2>Dashboard</h2>

<p>Welcome, <strong><?php echo $_SESSION["username"]; ?></strong>!</p>

<?php if (isset($_COOKIE["remember_user"])): ?>
<p>Cookie Stored Username: <?php echo $_COOKIE["remember_user"]; ?></p>
<?php endif; ?>

<a href="logout.php" class="logout-btn">Logout</a>

</div>

</body>
</html>
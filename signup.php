<?php
session_start();

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm = trim($_POST["confirm"]);

    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $error = "All fields are required.";
    } 
    elseif (strlen($username) < 4) {
        $error = "Username must be at least 4 characters.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    }
    elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    }
    else {
        $data = $username . "|" . $email . "|" . $password . "\n";
        file_put_contents("users.txt", $data, FILE_APPEND);
        $success = "Signup successful! You can now login.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Signup</title>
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
    width: 350px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    display: grid;
    gap: 15px;
}

h2 {
    text-align: center;
    font-size: 50px;
    margin: 0;
    padding: 0; /* removes padding */
}

form {
    display: grid;
    gap: 12px;
}

input {
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

button {
    padding: 10px;
    border: none;
    border-radius: 6px;
    background-color: #667eea;
    color: white;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background-color: #5a67d8;
}

.error { color: red; font-size: 14px; }
.success { color: green; font-size: 14px; }
.link { text-align: center; font-size: 14px; }
</style>
</head>
<body>

<div class="container">
<h2>Signup</h2>

<p class="error"><?php echo $error; ?></p>
<p class="success"><?php echo $success; ?></p>

<form method="POST">
    <input type="text" name="username" placeholder="Username">
    <input type="text" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    <input type="password" name="confirm" placeholder="Confirm Password">
    <button type="submit">Signup</button>
</form>

<div class="link">
    <a href="login.php">Already have an account? Login</a>
</div>
</div>

</body>
</html>
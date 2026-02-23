<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (empty($username) || empty($password)) {
        $error = "All fields required.";
    } else {

        $users = file("users.txt", FILE_IGNORE_NEW_LINES);

        foreach ($users as $user) {
            list($stored_user, $stored_email, $stored_pass) = explode("|", $user);

            if ($username == $stored_user && $password == $stored_pass) {

                $_SESSION["username"] = $username;
                setcookie("remember_user", $username, time() + 3600, "/");

                header("Location: dashboard.php?login=success");
                exit();
            }
        }

        $error = "Invalid login credentials.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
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

h2 { text-align: center; }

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
.link { text-align: center; font-size: 14px; }
</style>
</head>
<body>

<div class="container">
<h2>Login</h2>

<p class="error"><?php echo $error; ?></p>

<form method="POST">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Login</button>
</form>

<div class="link">
    <a href="signup.php">Create Account</a>
</div>
</div>

</body>
</html>
<?php
session_start();

// Hardcoded user (for demo)
$valid_username = "admin";
$valid_password = "1234";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION["user"] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
</head>
<body>

<h2 class="form-title">Welcome To Auto Parts Inventory</h2>

<!-- FIX: use form instead of div -->
<form class="form" method="POST" action="">
  <input class="form-user" type="text" name="username" placeholder="Username" required><br><br>
  <input class="form-password" type="password" name="password" placeholder="Password" required><br><br>
  <button class="form-button" type="submit">Login</button>
</form>

<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

</body>

<style>
.form {
    display: flex;      
    justify-content: center;
    align-items: center;
    flex-direction: column; 
    margin: 20px 0; /* FIX: removed space in 20 px */
    padding: 80px;
}

.form-title {
    margin-bottom: 20px; /* FIX: corrected */
    text-align: center;
}

.form-user, .form-password {
    padding: 10px;
    margin: 10px 0;
    width: 200px;
    background-color: #becfe3;
}

.form-button {
    padding: 10px 20px;
    background-color: #007BFF;
    color: white;
    border: none;
    cursor: pointer;
}
</style>
</html>
<?php
session_start();




?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
</head>
<body>

<h2>Welcome Ibrahim Bhai Aap Yaha Se Kam Start  <?php echo $_SESSION["user"]; ?>!
</h2>

<a href="logout.php">Logout</a>
</body>
</html>
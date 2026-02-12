<!-- admin_signup.php -->
<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $check_sql = "SELECT * FROM admins WHERE username='$username'";
  $check_result = $conn->query($check_sql);

  if ($check_result->num_rows > 0) {
    $error = "Username already exists!";
  } else {
    $sql = "INSERT INTO admins (username, password) VALUES ('$username', '$password')";
    if ($conn->query($sql) === TRUE) {
      header("Location: admin_login.php");
      exit();
    } else {
      $error = "Signup failed!";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Sign Up - Foodie</title>
  <style>
    body {
      background-color: #111;
      color: #fff;
      font-family: 'DM Sans', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .signup-box {
      background-color: #1e1e1e;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(255, 255, 255, 0.05);
    }
    .signup-box h2 {
      color: #f4c76e;
      margin-bottom: 20px;
    }
    .signup-box input {
      display: block;
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: none;
      background: #2c2c2c;
      color: white;
    }
    .signup-box button {
      background-color: #f4c76e;
      color: #000;
      border: none;
      padding: 10px 20px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 10px;
    }
    .signup-box a {
      color: #f4c76e;
      text-decoration: none;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <form method="POST" class="signup-box">
    <h2>Create Admin Account</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Sign Up</button>
    <p>Already have an account? <a href="admin_login.php">Login</a></p>
  </form>
</body>
</html>
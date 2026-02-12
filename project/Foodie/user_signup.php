<?php
session_start();

// Error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection
$conn = new mysqli("localhost", "root", "", "restaurant");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle signup
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $repeat_password = $_POST['repeat_password'];

    if (empty($name) || empty($email) || empty($password) || empty($repeat_password)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: user_signup.php");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format.";
        header("Location: user_signup.php");
        exit;
    }

    if ($password !== $repeat_password) {
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: user_signup.php");
        exit;
    }

    // Password pattern
    $password_pattern = '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/';
    if (!preg_match($password_pattern, $password)) {
        $_SESSION['error'] = "Password must be at least 8 characters long, include uppercase, lowercase, number, and special character.";
        header("Location: user_signup.php");
        exit;
    }

    // Check email existence
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "This email is already registered.";
        $stmt->close();
        header("Location: user_signup.php");
        exit;
    }
    $stmt->close();

    // Insert user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $insert = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $insert->bind_param("sss", $name, $email, $hashed_password);
    if ($insert->execute()) {
        $_SESSION['success'] = "Signup successful! Please login.";
        $insert->close();
        $conn->close();
        header("Location: user_login.php");
        exit;
    } else {
        $_SESSION['error'] = "Signup failed. Please try again.";
        $insert->close();
        header("Location: user_signup.php");
        exit;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>User Signup</title>
  <style>
    :root {
      --eerie-black-2: #1e1e1e;
      --gold-crayola: hsl(38, 61%, 73%);
      --quick-silver: #a0a0a0;
      --smoky-black-1: #2c2c2c;
      --white: #ffffff;
      --shadow-1: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    body {
      background-color: var(--smoky-black-1);
      color: var(--white);
      font-family: Arial, sans-serif;
      display: flex; justify-content: center; align-items: center;
      height: 100vh; margin: 0;
    }
    .form-wrapper {
      background: var(--eerie-black-2);
      padding: 20px;
      border-radius: 8px;
      box-shadow: var(--shadow-1);
      width: 350px;
    }
    h2 { color: var(--gold-crayola); text-align: center; }
    input {
      width: 100%; padding: 10px; margin: 8px 0;
      border: 1px solid var(--quick-silver);
      border-radius: 4px; background: var(--smoky-black-1);
      color: var(--white);
    }
    button {
      width: 100%; padding: 10px; margin-top: 15px;
      background: var(--gold-crayola); color: var(--smoky-black-1);
      font-weight: bold; border: none; border-radius: 4px;
      cursor: pointer;
    }
    a { color: var(--gold-crayola); text-decoration: none; }
    a:hover { text-decoration: underline; }
    p { text-align: center; }

    .message {
      text-align: center;
      margin-bottom: 10px;
      font-weight: bold;
      color: #ff6666;
    }
    .success {
      color: #88cc88;
    }
  </style>
</head>
<body>
  <div class="form-wrapper">
    <h2>Create User Account</h2>

    <?php
    if (isset($_SESSION['error'])) {
        echo '<div class="message">' . htmlspecialchars($_SESSION['error']) . '</div>';
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
        echo '<div class="message success">' . htmlspecialchars($_SESSION['success']) . '</div>';
        unset($_SESSION['success']);
    }
    ?>

    <form method="POST" action="user_signup.php">
      <input type="text" name="name" placeholder="Enter name" required>
      <input type="email" name="email" placeholder="Enter email" required>
      <input type="password" name="password" placeholder="Enter password" required>
      <input type="password" name="repeat_password" placeholder="Repeat password" required>
      <button type="submit">Sign Up</button>
    </form>
    <p>Already have an account? <a href="user_login.php">Login here</a></p>
  </div>
</body>
</html>

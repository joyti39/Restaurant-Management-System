<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "root", "", "restaurant");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create logins table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS logins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    user_name VARCHAR(255),
    login_time DATETIME DEFAULT CURRENT_TIMESTAMP
)");

if (isset($_SESSION['success'])) {
    $signupSuccess = $_SESSION['success'];
    unset($_SESSION['success']);
} else {
    $signupSuccess = null;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: user_login.php");
        exit;
    }

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            // Save login log
            $uid = $user['id'];
            $uname = $conn->real_escape_string($user['name']);
            $conn->query("INSERT INTO logins (user_id, user_name) VALUES ($uid, '$uname')");

            $stmt->close();
            $conn->close();
            header("Location: index.php");
            exit;
        } else {
            $_SESSION['error'] = "Incorrect password.";
        }
    } else {
        $_SESSION['error'] = "No account found with this email.";
    }

    $stmt->close();
    header("Location: user_login.php");
    exit;
}
$conn->close();
?>
<!-- HTML Section same as before -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>User Login</title>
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
    .message {
      text-align: center;
      margin-bottom: 10px;
      font-weight: bold;
      color: #ff6666;
    }
    .success { color: #88cc88; }
  </style>
</head>
<body>
  <div class="form-wrapper">
    <h2>User Login</h2>
    <?php
    if (!empty($signupSuccess)) {
        echo '<div class="message success">' . htmlspecialchars($signupSuccess) . '</div>';
    }
    if (isset($_SESSION['error'])) {
        echo '<div class="message">' . htmlspecialchars($_SESSION['error']) . '</div>';
        unset($_SESSION['error']);
    }
    ?>
    <form method="POST" action="user_login.php">
      <input type="email" name="email" placeholder="Enter email" required>
      <input type="password" name="password" placeholder="Enter password" required>
      <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="user_signup.php">Sign up here</a></p>
  </div>
</body>
</html>

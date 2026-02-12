<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "restaurant");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

define('UPLOAD_DIR', 'admin/uploads/');
if (!file_exists(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0777, true);

// Background image upload
if (isset($_POST['upload_bg']) && isset($_FILES['bg_image'])) {
    $bg_name = time() . "_" . basename($_FILES['bg_image']['name']);
    $bg_tmp = $_FILES['bg_image']['tmp_name'];
    if (move_uploaded_file($bg_tmp, UPLOAD_DIR . $bg_name)) {
        $conn->query("CREATE TABLE IF NOT EXISTS backgrounds (id INT AUTO_INCREMENT PRIMARY KEY, image TEXT)");
        $conn->query("DELETE FROM backgrounds");
        $conn->query("INSERT INTO backgrounds (image) VALUES ('$bg_name')");
    }
    header("Location: admin_dashboard.php");
    exit;
}

// CRUD: Menu
if (isset($_POST['add_menu'])) {
    $item_name = $conn->real_escape_string($_POST['item_name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $image_name = time() . "_" . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $image_name);
    $conn->query("INSERT INTO menu (item_name, description, price, image) VALUES ('$item_name', '$description', $price, '$image_name')");
    header("Location: admin_dashboard.php");
    exit;
}
if (isset($_GET['delete_menu'])) {
    $id = intval($_GET['delete_menu']);
    $img = $conn->query("SELECT image FROM menu WHERE id=$id")->fetch_assoc()['image'];
    if ($img) @unlink(UPLOAD_DIR . $img);
    $conn->query("DELETE FROM menu WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit;
}

// CRUD: Chefs
if (isset($_POST['add_chef'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $title = $conn->real_escape_string($_POST['title']);
    $image_name = time() . "_" . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $image_name);
    $conn->query("INSERT INTO chefs (name, title, image) VALUES ('$name', '$title', '$image_name')");
    header("Location: admin_dashboard.php");
    exit;
}
if (isset($_GET['delete_chef'])) {
    $id = intval($_GET['delete_chef']);
    $img = $conn->query("SELECT image FROM chefs WHERE id=$id")->fetch_assoc()['image'];
    if ($img) @unlink(UPLOAD_DIR . $img);
    $conn->query("DELETE FROM chefs WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit;
}

// CRUD: Reservations
if (isset($_GET['delete_res'])) {
    $id = intval($_GET['delete_res']);
    $conn->query("DELETE FROM reservations WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit;
}

// CRUD: Orders - Confirm and Delete
if (isset($_GET['confirm_order'])) {
    $order_id = intval($_GET['confirm_order']);
    $conn->query("UPDATE orders SET status='confirmed' WHERE id=$order_id");
    header("Location: order_confirmed.php?order_id=$order_id");
    exit;
}
if (isset($_GET['delete_order'])) {
    $order_id = intval($_GET['delete_order']);
    $conn->query("DELETE FROM order_items WHERE order_id=$order_id");
    $conn->query("DELETE FROM orders WHERE id=$order_id");
    header("Location: admin_dashboard.php");
    exit;
}

// Fetch data for display
$menu_result = $conn->query("SELECT * FROM menu ORDER BY created_at DESC");
$chefs_result = $conn->query("SELECT * FROM chefs ORDER BY created_at DESC");
$res_result = $conn->query("SELECT * FROM reservations ORDER BY created_at DESC");
$user_result = $conn->query("SELECT id, name FROM users");
$user_map = [];
while ($u = $user_result->fetch_assoc()) $user_map[$u['id']] = $u['name'];
$orders_result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");

// Background
$bg_result = $conn->query("SHOW TABLES LIKE 'backgrounds'");
$bg_image = "assets/images/event-3.jpg";
if ($bg_result && $bg_result->num_rows > 0) {
    $bg_query = $conn->query("SELECT image FROM backgrounds ORDER BY id DESC LIMIT 1");
    if ($bg_query && $row = $bg_query->fetch_assoc()) {
        $bg_image = "admin/uploads/" . $row['image'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: url('<?= $bg_image ?>') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      margin: 0;
      padding: 0;
    }
    nav {
      background-color: #1a1a1a;
      padding: 15px;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.4);
    }
    nav a {
      color:  #f4c76e;
      margin: 0 20px;
      text-decoration: none;
      font-weight: bold;
      font-size: 16px;
    }
    nav a:hover { color: white; }
    h1 {
      text-align: center;
      font-size: 36px;
      margin-top: 20px;
      color:  #f4c76e;
    }
    .special-header {
      text-align: center;
      margin: 20px auto;
    }
    .special-header .gold-text { color:  #f4c76e; font-size: 18px; letter-spacing: 2px; }
    .special-header .main-title { font-size: 42px; color: white; font-weight: bold; }
    section {
      background-color: rgba(0, 0, 0, 0.7);
      margin: 30px;
      padding: 25px;
      border-radius: 12px;
    }
    h2 {
      text-align: center;
      font-size: 28px;
      color:  #f4c76e;
      border-bottom: 1px solid  #f4c76e;
      margin-bottom: 20px;
    }
    form { margin-bottom: 20px; }
    input, textarea, select {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      background: #111;
      color: #fff;
      border: 1px solid #444;
      border-radius: 6px;
    }
    input[type="submit"], button {
      background-color:  #f4c76e;
      color: black;
      font-weight: bold;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      color: #eee;
    }
    th, td {
      border: 1px solid #444;
      padding: 10px;
      text-align: left;
    }
    th { background-color: #222; color:  #f4c76e; }
    img { width: 60px; border-radius: 8px; }
    a { color:  #f4c76e; text-decoration: none; }
    a:hover { text-decoration: underline; }
  </style>
</head>
<body>

<h1>Admin Dashboard</h1>
<nav>
  <a href="#menu">Menu</a>
  <a href="#chefs">Chefs</a>
  <a href="#reservations">Reservations</a>
  <a href="#orders">Orders</a>
  <a href="../Foodie/index.php" target="_blank">Home</a>
</nav>

<div class="special-header">
  <p class="gold-text">SPECIAL SELECTION</p>
  <h2 class="main-title">Delicious Management</h2>
</div>

<!-- Background Image Upload -->
<section>
  <h2>Change Background Image</h2>
  <form method="POST" enctype="multipart/form-data">
    <input type="file" name="bg_image" accept="image/*" required>
    <input type="submit" name="upload_bg" value="Upload Background">
  </form>
</section>

<!-- Menu Section -->
<section id="menu">
  <h2>Menu Items</h2>
  <form method="POST" enctype="multipart/form-data">
    <input type="text" name="item_name" placeholder="Item Name" required>
    <input type="text" name="description" placeholder="Description" required>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <input type="file" name="image" accept="image/*" required>
    <input type="submit" name="add_menu" value="Add Menu Item">
  </form>
  <table>
    <tr><th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Image</th><th>Action</th></tr>
    <?php $menu_result->data_seek(0); while($row = $menu_result->fetch_assoc()) { ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['item_name']) ?></td>
      <td><?= htmlspecialchars($row['description']) ?></td>
      <td><?= number_format($row['price'], 2) ?> Tk</td>
      <td><img src="admin/uploads/<?= htmlspecialchars($row['image']) ?>"></td>
      <td><a href="?delete_menu=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
    </tr>
    <?php } ?>
  </table>
</section>

<!-- Chefs -->
<section id="chefs">
  <h2>Our Chefs</h2>
  <form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Chef Name" required>
    <input type="text" name="title" placeholder="Chef Title" required>
    <input type="file" name="image" accept="image/*" required>
    <input type="submit" name="add_chef" value="Add Chef">
  </form>
  <table>
    <tr><th>ID</th><th>Name</th><th>Title</th><th>Image</th><th>Action</th></tr>
    <?php while($row = $chefs_result->fetch_assoc()) { ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['title']) ?></td>
      <td><img src="admin/uploads/<?= htmlspecialchars($row['image']) ?>"></td>
      <td><a href="?delete_chef=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
    </tr>
    <?php } ?>
  </table>
</section>

<!-- Reservations -->
<section id="reservations">
  <h2>Reservations</h2>
  <table>
    <tr><th>ID</th><th>Name</th><th>Phone</th><th>Guests</th><th>Date</th><th>Time</th><th>Message</th><th>Action</th></tr>
    <?php while($row = $res_result->fetch_assoc()) { ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['phone']) ?></td>
      <td><?= $row['person_count'] ?></td>
      <td><?= $row['reservation_date'] ?></td>
      <td><?= $row['reservation_time'] ?></td>
      <td><?= htmlspecialchars($row['message']) ?></td>
      <td><a href="?delete_res=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
    </tr>
    <?php } ?>
  </table>
</section>

<!-- Orders Section -->
<section id="orders">
  <h2>Customer Orders</h2>
  <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse: collapse;">
    <thead>
      <tr>
        <th>Order ID</th>
        <th>User</th>
        <th>Status</th>
        <th>Items</th>
        <th>Total</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php
    while ($order = $orders_result->fetch_assoc()) {
      $order_id = $order['id'];
      $items_result = $conn->query("SELECT * FROM order_items WHERE order_id=$order_id");
      $items = [];
      $total = 0;

      while ($item = $items_result->fetch_assoc()) {
        $items[] = $item['item_name'] . " x " . $item['quantity'];
        $total += $item['price'] * $item['quantity'];
      }

      $user_display = isset($order['user_id']) ? ($user_map[$order['user_id']] ?? 'User ID: '.$order['user_id']) : 'Guest';
    ?>
      <tr>
        <td><?= htmlspecialchars($order_id) ?></td>
        <td><?= htmlspecialchars($user_display) ?></td>
        <td><?= htmlspecialchars(ucfirst($order['status'])) ?></td>
        <td><?= htmlspecialchars(implode(", ", $items)) ?></td>
        <td><?= number_format($total, 2) ?> Tk</td>
        <td>
          <?php if ($order['status'] !== 'confirmed') { ?>
            <a href="/SE%20Poject/Foodie/index.php?order_id=<?= $order_id ?>#menu" onclick="return confirm('Confirm this order?')">Confirm</a> |

          <?php } ?>
          <a href="?delete_order=<?= $order_id ?>" onclick="return confirm('Delete this order?')">Delete</a>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</section>

<!-- Logins Section -->
<section id="logins">
  <h2>User Logins</h2>
  <table>
    <tr><th>Login ID</th><th>User ID</th><th>Name</th><th>Login Time</th></tr>
    <?php
    $login_result = $conn->query("SELECT * FROM logins ORDER BY login_time DESC");
    while($log = $login_result->fetch_assoc()) {
    ?>
    <tr>
      <td><?= $log['id'] ?></td>
      <td><?= $log['user_id'] ?></td>
      <td><?= htmlspecialchars($log['user_name']) ?></td>
      <td><?= $log['login_time'] ?></td>
    </tr>
    <?php } ?>
  </table>
</section>

</body>
</html> 
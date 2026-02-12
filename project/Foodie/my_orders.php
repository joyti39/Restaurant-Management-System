<?php
session_start();
$conn = new mysqli("localhost", "root", "", "restaurant");
if (!isset($_SESSION['user'])) {
    header("Location: user_login.php");
    exit;
}
$user_id = $_SESSION['user']['id'];

$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<h2>My Orders</h2>
<table>
  <tr><th>Order ID</th><th>Status</th><th>Total</th><th>Items</th></tr>
  <?php while ($order = $orders->fetch_assoc()) {
    $order_id = $order['id'];
    $items_result = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id");
    $items = [];
    $total = 0;
    while ($item = $items_result->fetch_assoc()) {
      $items[] = $item['item_name'] . " x " . $item['quantity'];
      $total += $item['price'] * $item['quantity'];
    }
  ?>
  <tr>
    <td><?= $order_id ?></td>
    <td><?= ucfirst($order['status']) ?></td>
    <td><?= number_format($total, 2) ?> Tk</td>
    <td><?= implode(", ", $items) ?></td>
  </tr>
  <?php } ?>
</table>

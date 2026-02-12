<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'message' => 'Please login first.']);
  exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['cart']) || !is_array($data['cart']) || count($data['cart']) === 0) {
  echo json_encode(['success' => false, 'message' => 'Cart is empty.']);
  exit;
}

$conn = new mysqli("localhost", "root", "", "restaurant");
if ($conn->connect_error) {
  echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
  exit;
}

$user_id = $_SESSION['user_id'];

$conn->begin_transaction();

try {
  // Insert order
  $stmt = $conn->prepare("INSERT INTO orders (user_id, status) VALUES (?, 'pending')");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $order_id = $stmt->insert_id;
  $stmt->close();

  // Insert order items
  $stmt = $conn->prepare("INSERT INTO order_items (order_id, item_id, item_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
  foreach ($data['cart'] as $item) {
    $stmt->bind_param("iisdi", $order_id, $item['id'], $item['name'], $item['price'], $item['quantity']);
    $stmt->execute();
  }
  $stmt->close();

  $conn->commit();
  echo json_encode(['success' => true]);
} catch (Exception $e) {
  $conn->rollback();
  echo json_encode(['success' => false, 'message' => 'Failed to place order.']);
}

$conn->close();
?>

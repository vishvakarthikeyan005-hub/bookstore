<?php
header('Content-Type: application/json');
require 'db_connect.php';
$action = $_POST['action'] ?? $_GET['action'] ?? '';
if ($action === 'add_book' && $_SERVER['REQUEST_METHOD'] === 'POST') {
$title     = htmlspecialchars(trim($_POST['title']     ?? ''));
$author    = htmlspecialchars(trim($_POST['author']    ?? ''));
$genre     = htmlspecialchars(trim($_POST['genre']     ?? 'General'));
$price     = (float)($_POST['price']     ?? 0);
$stock     = (int)  ($_POST['stock']     ?? 0);
$cover_url = '';
// Handle file upload
if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
$file = $_FILES['cover_image'];
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
if (in_array($file['type'], $allowedTypes) && $file['size'] <= 5 * 1024 * 1024) { // 5MB max
$uploadDir = __DIR__ . '/../uploads/';
$fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
$fileName = uniqid() . '_book_cover.' . $fileExtension;
$uploadPath = $uploadDir . $fileName;
if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
$cover_url = 'uploads/' . $fileName;
}
}
}
if (strlen($title) < 2 || strlen($author) < 2 || $price <= 0 || $stock < 0) {
echo json_encode(['success' => false, 'message' => 'Invalid book details.']);
exit;
}
$stmt = $conn->prepare(
"INSERT INTO books (title, author, genre, price, stock, cover_url) VALUES (?,?,?,?,?,?)"
);
$stmt->bind_param('sssdis', $title, $author, $genre, $price, $stock, $cover_url);
$stmt->execute();
$newId = $conn->insert_id;
$stmt->close();
echo json_encode(['success' => true, 'message' => "Book added (ID: $newId)."]);
} elseif ($action === 'delete_book' && $_SERVER['REQUEST_METHOD'] === 'POST') {
$bookId = (int)($_POST['book_id'] ?? 0);

if ($bookId <= 0) {
echo json_encode(['success' => false, 'message' => 'Invalid book ID.']);
exit;
}
$stmt = $conn->prepare("DELETE FROM books WHERE book_id = ?");
$stmt->bind_param('i', $bookId);
$stmt->execute();
$affected = $stmt->affected_rows;
$stmt->close();
if ($affected > 0)
echo json_encode(['success' => true, 'message' => 'Book deleted.']);
else
echo json_encode(['success' => false, 'message' => 'Book not found.']);
} elseif ($action === 'fetch_orders' && $_SERVER['REQUEST_METHOD'] === 'GET') {
$orders = [];
$result = $conn->query(
"SELECT o.order_id, o.customer_name, o.customer_email,
b.title, o.quantity, o.total_price, o.order_date
FROM orders o
JOIN books b ON o.book_id = b.book_id
ORDER BY o.order_date DESC"
);
while ($row = $result->fetch_assoc()) {
$orders[] = $row;
}
echo json_encode($orders);
} else {
http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Unknown action.']);
}
$conn->close();
?>

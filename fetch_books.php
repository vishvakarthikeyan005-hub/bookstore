<?php
header('Content-Type: application/json');
require 'db_connect.php'
$books = [];
$result = $conn->query("SELECT book_id, title, author, genre, price, stock, cover_url FROM books ORDER BY title ASC")
while ($row = $result->fetch_assoc()) {
$books[] = [
'book_id'   => (int)$row['book_id'],
'title'     => $row['title'],
'author'    => $row['author'],
'genre'     => $row['genre'],
'price'     => (float)$row['price'],
'stock'     => (int)$row['stock'],
'cover_url' => $row['cover_url']
];
}
echo json_encode($books);
$conn->close();
?>

<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    die("Akses ditolak.");
}

$query = "
    SELECT o.id, o.qty, o.total, u.name AS user_name,
           p.name AS product_name
    FROM orders o
    LEFT JOIN users u ON u.id = o.user_id
    LEFT JOIN products p ON p.id = o.product_id
    ORDER BY o.id DESC
    LIMIT 50
";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    echo htmlspecialchars($row['user_name'] ?? '(user dihapus)') . " - ";
    echo htmlspecialchars($row['product_name'] ?? '(produk dihapus)') . " - ";
    echo "Rp " . number_format($row['total'], 2, ',', '.') . "<br>";
}
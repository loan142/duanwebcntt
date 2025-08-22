<?php
include "connect.php";

$maC = $_GET['MaC'] ?? '';

if (!$maC) {
    echo json_encode(["error" => "Thiếu mã cây"]);
    exit;
}

$sql = "SELECT * FROM caytrong WHERE MaC=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $maC);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

echo json_encode($data ?: ["error" => "Không tìm thấy"]);

// Log kiểm tra dữ liệu nhận được
error_log("Dữ liệu PUT: " . print_r($_PUT, true));

$stmt->close();
$conn->close();
?>

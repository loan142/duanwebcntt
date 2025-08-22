<?php
include "connect.php";
parse_str(file_get_contents("php://input"), $_PUT);

$maC = $_PUT['MaC'] ?? '';
$tenC = $_PUT['TenC'] ?? '';
$cachSuDung = $_PUT['CachSuDung'] ?? '';

if (!$maC || !$tenC || !$cachSuDung) {
    echo json_encode(["error" => "Thiếu dữ liệu"]);
    exit;
}

$sql = "UPDATE caytrong SET TenC=?, CachSuDung=? WHERE MaC=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $tenC, $cachSuDung, $maC);

echo $stmt->execute() ? json_encode(["message" => "Cập nhật thành công"])
                      : json_encode(["error" => $stmt->error]);
// Log kiểm tra dữ liệu nhận được
error_log("Dữ liệu PUT: " . print_r($_PUT, true));


$stmt->close();
$conn->close();
?>

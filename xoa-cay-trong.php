<?php
include "connect.php";
parse_str(file_get_contents("php://input"), $_DELETE);

$maC = $_DELETE['MaC'] ?? '';

if (!$maC) {
    echo json_encode(["error" => "Thiếu mã cây"]);
    exit;
}

$sql = "DELETE FROM caytrong WHERE MaC=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $maC);

echo $stmt->execute() ? json_encode(["message" => "Xóa thành công"])
                      : json_encode(["error" => $stmt->error]);

$stmt->close();
$conn->close();
?>

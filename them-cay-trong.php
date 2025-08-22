<?php
header('Content-Type: application/json');
include "connect.php";

$input = json_decode(file_get_contents("php://input"), true);

$Mac = $input['MaC'] ?? $_POST['MaC'] ?? '';
$TenC = $input['TenC'] ?? $_POST['TenC'] ?? '';
$CachSuDung = $input['CachSuDung'] ?? $_POST['CachSuDung'] ?? '';

if ($Mac && $TenC && $CachSuDung) {
    $stmt = $conn->prepare("INSERT INTO CayTrong (MaC, TenC, CachSuDung) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $Mac, $TenC, $CachSuDung);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Thêm thành công"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Lỗi khi thêm dữ liệu", "error" => $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Thiếu dữ liệu"]);
}

$conn->close();
?>

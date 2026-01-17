<?php
session_start();
include("../includes/db.php");

$data = json_decode(file_get_contents("php://input"), true);

if (isset($_SESSION['user_id']) && isset($data['image']) && isset($data['test_id'])) {
    $user_id = $_SESSION['user_id'];
    $test_id = intval($data['test_id']);
    $image_data = $data['image'];

    $folder = "../uploads/webcam_snaps/";
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $img_name = "snap_" . $user_id . "_" . time() . ".png";
    $img_path = $folder . $img_name;

    $img_data = explode(',', $image_data)[1];
    file_put_contents($img_path, base64_decode($img_data));

    // Save log to DB
    $stmt = $conn->prepare("INSERT INTO webcam_logs (student_id, test_id, image_path, timestamp) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $user_id, $test_id, $img_path);
    $stmt->execute();
    echo "Saved";
} else {
    http_response_code(400);
    echo "Invalid request";
}
?>

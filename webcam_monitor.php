<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$test_id = intval($_GET['test_id'] ?? 0);
$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM tests WHERE id = $test_id");
$test = $result->fetch_assoc();

$now = date("Y-m-d H:i:s");

if (!$test || $now < $test['start_time'] || $now > $test['end_time']) {
    echo "This exam is not active at this time.";
    exit();
}
?>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
$test_id = $_GET['test_id']; // from URL like ?test_id=3
?>

<!DOCTYPE html>
<html>
<head>
    <title>Webcam Monitoring</title>
</head>
<body>
    <h2>CBT Webcam Monitoring</h2>
    <video id="video" width="400" autoplay></video>
    <canvas id="canvas" style="display: none;"></canvas>

    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const context = canvas.getContext('2d');

        // Access webcam
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => {
                video.srcObject = stream;
            })
            .catch(err => {
                console.error("Camera error: " + err);
            });

        function captureAndSend() {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            const dataURL = canvas.toDataURL('image/png');

            fetch('save_snap.php', {
                method: 'POST',
                body: JSON.stringify({
                    image: dataURL,
                    test_id: <?php echo $test_id; ?>
                }),
                headers: {
                    'Content-Type': 'application/json'
                }
            });
        }

        // Capture image every 15 seconds
        setInterval(captureAndSend, 15000);
    </script>
</body>
</html>

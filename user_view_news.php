<?php
// Database configuration
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'artg'; // Use your actual database name

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all news
$sql = "SELECT * FROM news ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RP ARTGALLERY- Latest News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            color: #222;
        }
        .news-header {
            background: linear-gradient(90deg,rgb(0, 82, 169) 0%,rgb(95, 215, 255) 100%);
            color: #fff;
            padding: 30px 0 20px 0;
            text-align: center;
            letter-spacing: 2px;
            font-family: 'Segoe UI', Arial, sans-serif;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }
        .breaking-bar {
            background: #007bff;
            color: #fff;
            font-weight: bold;
            padding: 8px 0;
            text-align: center;
            letter-spacing: 1px;
            font-size: 1.1rem;
            margin-bottom: 30px;
            animation: blink 1s linear infinite alternate;
        }
        @keyframes blink {
            0% { opacity: 1; }
            100% { opacity: 0.8; }
        }
        .card {
            background: #fff;
            border: 1px solid #007bff;
            box-shadow: 0 2px 10px rgba(0,123,255,0.08);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 6px 24px rgba(0,123,255,0.18);
        }
        .card-title {
            color: #007bff;
            font-weight: bold;
            font-size: 1.3rem;
        }
        .card-footer {
            background: #fff;
            border-top: 1px solid #007bff;
            color: #007bff;
            font-size: 0.95rem;
        }
        .news-logo {
            width: 60px;
            height: 60px;
            object-fit: contain;
            margin-right: 15px;
        }
        .news-channel-name {
            font-size: 2.2rem;
            font-weight: bold;
            letter-spacing: 2px;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="news-header d-flex align-items-center justify-content-center">
        <img src="https://img.icons8.com/color/96/000000/news.png" alt="News Logo" class="news-logo">
        <span class="news-channel-name">RP ARTSCAPE NEWS</span>
    </div>
    <div class="breaking-bar">
        BREAKING NEWS: Stay tuned for the latest updates!
    </div>
    <div class="container">
        <div class="row">
            <?php
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                                <p class="card-text"><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
                            </div>
                            <div class="card-footer text-muted">
                                <span class="me-2"><i class="bi bi-clock"></i></span>
                                <?php echo htmlspecialchars($row['created_at']); ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p class='text-center text-danger'>No news found.</p>";
            }
            ?>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>
</html>
<?php
$conn->close();
?>
<div class="container mt-4 mb-4 text-center">
    <a href="user_dashboard.php" class="btn btn-primary">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
</div>
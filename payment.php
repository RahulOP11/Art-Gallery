<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "artg");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get order ID from URL
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

$commission = null;
if ($order_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM commissions WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $commission = $result->fetch_assoc();
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Commission Receipt</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background:rgb(123, 213, 255);
            padding: 40px;
            color: #333;
        }

        .receipt-container {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 30px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            color: #2b2b2b;
        }

        .receipt-section {
            margin-top: 20px;
        }

        .label {
            font-weight: bold;
            margin-right: 10px;
        }

        .info {
            margin-bottom: 12px;
        }

        .thank-you {
            text-align: center;
            margin-top: 40px;
            font-size: 18px;
            color:rgb(34, 170, 39);
        }

        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <?php if ($commission): ?>
            <h2 style="font-size:2.2em; font-weight:900; text-decoration:underline;">Commission Submission Receipt</h2>
            <p style="text-align:center; color:#555; margin-bottom:20px;">
              Here are the details of your commission request.
            </p>
            <div class="receipt-section">
                <div class="info"><span class="label">Order ID:</span> <?= htmlspecialchars($commission['id']) ?></div>
                <div class="info"><span class="label">Name:</span> <?= htmlspecialchars($commission['name']) ?></div>
                <div class="info"><span class="label">Email:</span> <?= htmlspecialchars($commission['email']) ?></div>
                <div class="info"><span class="label">Phone:</span> <?= htmlspecialchars($commission['ph_no']) ?></div>
                <div class="info"><span class="label">Medium:</span> <?= htmlspecialchars($commission['medium']) ?></div>
                <div class="info"><span class="label">Size:</span> <?= htmlspecialchars($commission['size']) ?></div>
                <div class="info"><span class="label">Preferred Artist:</span> <?= htmlspecialchars($commission['com_artist']) ?></div>
                <div class="info"><span class="label">Submitted At:</span> <?= htmlspecialchars($commission['created_at']) ?></div>
                <hr>
                <div class="info"><span class="label">Vision:</span><br><?= nl2br(htmlspecialchars($commission['vision'])) ?></div>
            </div>
            <div class="thank-you">
              ✅ Thank you for your submission! Our team will contact you shortly to discuss your commission in detail.
            </div>
            <div style="text-align:center; margin-top:25px;">
             
            </div>
            <script>
              function downloadReceipt() {
                const element = document.querySelector('.receipt-container');
                const receiptHtml = `
                  <html>
                  <head>
                    <meta charset="UTF-8">
                    <title>Commission Receipt</title>
                    <style>
                      body { font-family: 'Segoe UI', sans-serif; background: #fff; color: #333; }
                      .receipt-container { max-width: 700px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; }
                      h2 { text-align: center; color: #2b2b2b; }
                      .receipt-section { margin-top: 20px; }
                      .label { font-weight: bold; margin-right: 10px; }
                      .info { margin-bottom: 12px; }
                      .thank-you { text-align: center; margin-top: 40px; font-size: 18px; color:rgb(34, 170, 39); }
                      hr { margin: 20px 0; border: none; border-top: 1px solid #ddd; }
                    </style>
                  </head>
                  <body>${element.innerHTML}</body>
                  </html>
                `;
                const blob = new Blob([receiptHtml], {type: 'text/html'});
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'commission_receipt.html';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
              }
            </script>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:25px;">
              <a href="user_dashboard.php" style="display:inline-block; padding:10px 22px; font-size:16px; background:#eee; color:#2196f3; border:none; border-radius:5px; text-decoration:none; cursor:pointer;">
              ⬅️ Back to Dashboard
              </a>
              <button onclick="downloadReceipt()" style="padding:10px 22px; font-size:16px; background:#2196f3; color:#fff; border:none; border-radius:5px; cursor:pointer;">
              ⬇️ Download Receipt
              </button>
            </div>
        <?php else: ?>
            <h2>❌ Invalid Order ID</h2>
            <p style="text-align:center;">No commission record found for the given order.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php
// Start session and include DB connection
session_start();
include("db_connect.php");

// Check if ID is provided in URL
if (!isset($_GET['id'])) {
    echo "<h2>Artwork ID is missing!</h2>";
    exit();
}

$artwork_id = intval($_GET['id']);

// Fetch artwork details
$sql = "SELECT * FROM pay_artwork WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $artwork_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<h2>Artwork not found!</h2>";
    exit();
}

$art = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment - <?php echo htmlspecialchars($art['title']); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .payment-container {
            background: #fff;
            max-width: 700px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            padding: 20px;
        }
        img.art-image {
        display: block;
        max-width: 100%;
         height: auto;
          border-radius: 10px;
          margin: 0 auto;
    }
        h2, p {
            margin: 10px 0;
        }
        .price {
            color: green;
            font-size: 1.5em;
            font-weight: bold;
        }
        .payment-form {
            margin-top: 20px;
        }
        input[type="text"], input[type="email"] {
            padding: 10px;
            width: 100%;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #aaa;
        }
        .btn {
            padding: 12px 20px;
            background-color: #0077cc;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #005fa3;
        }

        body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
    margin: 0;
    padding: 20px;
}
    </style>
</head>
<body>

<div class="payment-container">
    <img src="<?php echo htmlspecialchars($art['image_path']); ?>" alt="Artwork Image" class="art-image">
    <h2><?php echo htmlspecialchars($art['title']); ?></h2>
    <p><strong>Artist:</strong> <?php echo htmlspecialchars($art['artist_f']); ?></p>
    <p><strong>Medium:</strong> <?php echo htmlspecialchars($art['section']); ?></p>
    <p class="price">Price: ₹<?php echo number_format($art['price'], 2); ?></p>


<form class="payment-form" action="download_bill.php" method="POST" id="paymentForm">
    <input type="hidden" name="artwork_id" value="<?php echo $art['id']; ?>">
    <input type="text" name="buyer_name" placeholder="Your Full Name" required>
    <input type="email" name="buyer_email" placeholder="Your Email" required>
    <input type="text" name="nationality" placeholder="Nationality" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <input type="text" name="address" placeholder="Complete Address" required>
    <input type="text" name="state" placeholder="State" required>

    <label><strong>Payment Method:</strong></label><br>
    <input type="radio" name="payment_method" value="cod" id="cod" checked> <label for="cod">Cash on Delivery</label>
    <input type="radio" name="payment_method" value="online" id="online"> <label for="online">Online Payment</label>
    <br><br>

    <div id="onlinePaymentSection" style="display:none;">
    <p><strong>UPI ID:</strong> rpartscapegallery@upi</p>
    <p><strong>Scan this QR code to pay:</strong></p>
    <img id="qrImage" src="" width="200" height="200" alt="QR Code"><br>
    <label>
        <input type="checkbox" name="payment_done" id="payment_done" required>
        I have made the payment
    </label>
    <br><br>
</div>

    <button class="btn" type="submit">Proceed to Download Bill</button>
</form>

</div>
<script>
function generateQR() {
    // Get price and buyer name (optional, can be improved)
    var price = "<?php echo (float)$art['price']; ?>";
    var upiId = "artgallery@upi";
    var name = document.querySelector('input[name="buyer_name"]').value || "ArtGallery";
    var qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" +
        encodeURIComponent("upi://pay?pa=" + upiId + "&pn=" + name + "&am=" + price);
    document.getElementById('qrImage').src = qrUrl;
}

document.getElementById('cod').addEventListener('change', function() {
    document.getElementById('onlinePaymentSection').style.display = 'none';
    document.getElementById('payment_done').required = false;
});
document.getElementById('online').addEventListener('change', function() {
    document.getElementById('onlinePaymentSection').style.display = 'block';
    document.getElementById('payment_done').required = true;
    generateQR();
});
// Regenerate QR if name changes (optional)
document.querySelector('input[name="buyer_name"]').addEventListener('input', function() {
    if(document.getElementById('online').checked) generateQR();
});
</script>
</body>
</html>

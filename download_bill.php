
<?php
session_start();
include("db_connect.php");

// Get form data
$artwork_id = $_POST['artwork_id'];
$buyer_name = $_POST['buyer_name'];
$buyer_email = $_POST['buyer_email'];
$nationality = $_POST['nationality'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$state = $_POST['state'];
$payment_method = $_POST['payment_method'];

// Determine payment status
$payment_status = 'pending';
if ($payment_method === 'online' && isset($_POST['payment_done'])) {
    $payment_status = 'successful';
}

// Insert into orders table
$stmt = $conn->prepare("INSERT INTO orders (artwork_id, buyer_name, buyer_email, nationality, phone, address, state,
 payment_method, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssssss", $artwork_id, $buyer_name, $buyer_email, 
$nationality, $phone, $address, $state, $payment_method, $payment_status);
$stmt->execute();

// Get the inserted order ID for fetching details later
$order_id = $stmt->insert_id;

// Fetch artwork details if needed
$art_stmt = $conn->prepare("SELECT * FROM pay_artwork WHERE id = ?");
$art_stmt->bind_param("i", $artwork_id);
$art_stmt->execute();
$art_result = $art_stmt->get_result();
$art = $art_result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Download Bill</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            margin: 0;
            padding: 0;
        }
        .bill-container {
            background: #fff;
            max-width: 600px;
            margin: 40px auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            padding: 30px 40px;
        }
        .status-success { color: #4BB543; font-weight: bold; }
        .status-pending { color: #e67e22; font-weight: bold; }
        .btn {
            margin-top: 30px;
            padding: 12px 24px;
            background-color: #0077cc;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover {
            background-color: #005fa3;
        }
    </style>
</head>
<body>
    <div class="bill-container">
        <h2>Art Gallery Bill</h2>
      
<div class="bill-datetime">
    <?php echo date("d-m-Y h:i A"); ?>
</div>
        <hr>
        <h3>Artwork Details</h3>
        <p><strong>Title:</strong> <?php echo htmlspecialchars($art['title']); ?></p>
        <p><strong>Artist:</strong> <?php echo htmlspecialchars($art['artist_f']); ?></p>
        <p><strong>Medium:</strong> <?php echo htmlspecialchars($art['section']); ?></p>
        <p><strong>Price:</strong> ₹<?php echo number_format($art['price'], 2); ?></p>
        <hr>
        <h3>Buyer Details</h3>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($buyer_name); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($buyer_email); ?></p>
        <p><strong>Nationality:</strong> <?php echo htmlspecialchars($nationality); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($address); ?></p>
        <p><strong>State:</strong> <?php echo htmlspecialchars($state); ?></p>
        <hr>
        <h3>Payment</h3>
        <p><strong>Method:</strong> <?php echo ($payment_method === 'online') ? 'Online Payment' : 'Cash on Delivery'; ?></p>
        <p><strong>Status:</strong>
            <span class="<?php echo ($payment_status === 'successful') ? 'status-success' : 'status-pending'; ?>">
                <?php echo ($payment_status === 'successful') ? 'Payment Successful' : 'Payment Pending'; ?>
            </span>
        </p>
        <a class="btn" href="buy_artworks.php">Back to Gallery</a>
        <button class="btn" onclick="window.print()">Print Bill</button>
    </div>
</body>

<!-- Celebration Animation: Balloons and Stars Falling Down -->
<div id="celebration"></div>
<div class="congrats-message">🎉 Congratulations! 🎉</div>
<script>
function randomBetween(a, b) {
    return Math.random() * (b - a) + a;
}
function createFalling(type) {
    const el = document.createElement('div');
    el.className = type;
    el.style.left = randomBetween(2, 98) + 'vw';
    el.style.animationDuration = randomBetween(2.5, 4.5) + 's';
    if (type === 'balloon') {
        el.style.background = 'hsl(' + randomBetween(0, 360) + ', 80%, 60%)';
    } else if (type === 'star') {
        el.innerHTML = '★';
        el.style.color = 'hsl(' + randomBetween(40, 60) + ', 90%, 60%)';
        el.style.fontSize = randomBetween(18, 32) + 'px';
    }
    document.getElementById('celebration').appendChild(el);
    setTimeout(() => el.remove(), 5000);
}
// Balloons
for (let i = 0; i < 10; i++) {
    setTimeout(() => createFalling('balloon'), i * 250);
}
// Stars
for (let i = 0; i < 20; i++) {
    setTimeout(() => createFalling('star'), i * 120);
}


setTimeout(function() {
    document.querySelector('.congrats-message').style.display = 'none';
}, 3000);
</script>
<style>
#celebration {
    position: fixed;
    left: 0; top: 0; width: 100vw; height: 100vh;
    pointer-events: none; z-index: 9999;
}
.balloon {
    position: absolute;
    top: -70px;
    width: 36px; height: 50px;
    border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
    opacity: 0.85;
    animation: fallDown 4s linear forwards;
    box-shadow: 0 8px 16px rgba(0,0,0,0.08);
}
.bill-datetime {
    text-align: left;
    font-size: 1em;
    color: #888;
    font-weight: normal;
    margin-bottom: 10px;
}
.star {
    position: absolute;
    top: -40px;
    opacity: 0.9;
    animation: fallDown 3.2s linear forwards;
    text-shadow: 0 0 8px #fffbe6;
    pointer-events: none;
}
@keyframes fallDown {
    0% { transform: translateY(0) scale(1) rotate(0deg); opacity: 0.9; }
    80% { opacity: 1; }
    100% { transform: translateY(110vh) scale(1.1) rotate(360deg); opacity: 0; }
}
.congrats-message {
    position: fixed;
    top: 30px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 2.2em;
    color:rgb(57, 170, 0);
    font-weight: bold;
    text-shadow: 0 2px 8px #fffbe6, 0 0 10px #ffecb3;
    z-index: 10000;
    animation: popIn 1s cubic-bezier(.68,-0.55,.27,1.55);
}
@keyframes popIn {
    0% { transform: translateX(-50%) scale(0.5); opacity: 0; }
    80% { transform: translateX(-50%) scale(1.1); opacity: 1; }
    100% { transform: translateX(-50%) scale(1); opacity: 1; }
}
</style>
</html>
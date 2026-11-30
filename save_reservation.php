<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Security check: ensure user is authenticated
    if (!isset($_SESSION['user_id'])) {
        header("Location: auth/login.php");
        exit;
    }

    $user_id   = $_SESSION['user_id'];
    $full_name = htmlspecialchars(trim($_POST['full_name']));
    $phone     = htmlspecialchars(trim($_POST['phone']));
    $res_date  = $_POST['reservation_date'];
    $res_time  = htmlspecialchars(trim($_POST['reservation_time']));
    $party_size = (int)$_POST['party_size'];
    // Free reservation - no payment required
    $payment_id = 'FREE-' . strtoupper(uniqid());

    // Insert Reservation
    $stmt = $conn->prepare("INSERT INTO reservations (user_id, full_name, phone, reservation_date, reservation_time, party_size, razorpay_payment_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssis", $user_id, $full_name, $phone, $res_date, $res_time, $party_size, $payment_id);

    if ($stmt->execute()) {
        $booking_id = $conn->insert_id;
        $success = true;
    } else {
        $success = false;
        $error_msg = $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: restaurant.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reservation Confirmed | Royal Restaurant</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    @media print {
      body { background: #fff !important; color: #000 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
      .no-print { display: none !important; }
      .certificate { box-shadow: none !important; border: 2px solid #C08552 !important; margin: 0 !important; }
      .cert-header { background: #C08552 !important; }
      .cert-badge { background: #C08552 !important; }
    }
    body { background: #1A120E; color: #FDFBF7; font-family: 'Outfit', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 30px 15px; }
    .certificate {
      max-width: 680px; width: 100%;
      background: #251B15;
      border-radius: 16px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.6);
      border: 1px solid rgba(192, 133, 82, 0.4);
      overflow: hidden;
    }
    .cert-header {
      background: linear-gradient(135deg, #C08552, #A66E40);
      padding: 35px 40px;
      text-align: center;
    }
    .cert-header h1 { font-family: 'Playfair Display', serif; color: #fff; font-size: 2rem; margin: 0 0 5px; }
    .cert-header p { color: rgba(255,255,255,0.85); font-size: 0.9rem; letter-spacing: 2px; text-transform: uppercase; margin: 0; }
    .cert-body { padding: 40px; }
    .cert-title {
      text-align: center;
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      color: #C08552;
      margin-bottom: 8px;
    }
    .cert-subtitle {
      text-align: center;
      color: rgba(253,251,247,0.6);
      font-size: 0.85rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      margin-bottom: 30px;
      padding-bottom: 25px;
      border-bottom: 1px dashed rgba(192,133,82,0.3);
    }
    .cert-guest { text-align: center; margin-bottom: 30px; }
    .cert-guest .label { color: rgba(253,251,247,0.5); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
    .cert-guest .name { font-family: 'Playfair Display', serif; font-size: 2rem; color: #FDFBF7; }
    .cert-details { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 30px; }
    .detail-box { background: rgba(192,133,82,0.08); border: 1px solid rgba(192,133,82,0.2); border-radius: 10px; padding: 15px 20px; }
    .detail-box .d-label { color: rgba(253,251,247,0.5); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
    .detail-box .d-value { color: #FDFBF7; font-weight: 600; font-size: 1rem; }
    .cert-badge {
      background: linear-gradient(135deg, #C08552, #A66E40);
      color: #fff;
      border-radius: 10px;
      padding: 18px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }
    .cert-badge span { font-size: 1rem; }
    .cert-badge strong { font-size: 1.3rem; }
    .cert-id { text-align: center; color: rgba(253,251,247,0.4); font-size: 0.75rem; letter-spacing: 1px; margin-bottom: 25px; font-family: monospace; }
    .btn-row { display: flex; gap: 15px; justify-content: center; }
    .btn { padding: 12px 28px; border-radius: 8px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; font-weight: 600; cursor: pointer; text-decoration: none; border: none; transition: 0.3s; }
    .btn-primary { background: #C08552; color: #fff; }
    .btn-primary:hover { background: #A66E40; }
    .btn-outline { background: transparent; color: #C08552; border: 1px solid #C08552; }
    .btn-outline:hover { background: rgba(192,133,82,0.1); }
  </style>
</head>
<body>
<?php if (isset($success) && $success): ?>

  <div class="certificate" id="certificate">
    <!-- Header -->
    <div class="cert-header">
      <h1>🍽️ Royal Restaurant</h1>
      <p>Official Dining Reservation Certificate</p>
    </div>

    <!-- Body -->
    <div class="cert-body">
      <div class="cert-title">Table Reservation Confirmed</div>
      <div class="cert-subtitle">✅ Reservation Successfully Secured</div>

      <div class="cert-guest">
        <div class="label">Reserved For</div>
        <div class="name"><?php echo htmlspecialchars($full_name); ?></div>
      </div>

      <div class="cert-details">
        <div class="detail-box">
          <div class="d-label">📅 Dining Date</div>
          <div class="d-value"><?php echo date('d M Y', strtotime($res_date)); ?></div>
        </div>
        <div class="detail-box">
          <div class="d-label">🕐 Arrival Time</div>
          <div class="d-value"><?php echo htmlspecialchars($res_time); ?></div>
        </div>
        <div class="detail-box">
          <div class="d-label">👥 Party Size</div>
          <div class="d-value"><?php echo htmlspecialchars($party_size); ?> Guest<?php echo $party_size > 1 ? 's' : ''; ?></div>
        </div>
        <div class="detail-box">
          <div class="d-label">📞 Contact</div>
          <div class="d-value"><?php echo htmlspecialchars($phone); ?></div>
        </div>
      </div>

      <div class="cert-badge">
        <span>📍 #121, Sector 34 A, Chandigarh</span>
        <strong>FREE ✓</strong>
      </div>

      <div class="cert-id">
        Booking ID: <?php echo htmlspecialchars($payment_id); ?> &nbsp;|&nbsp; <?php echo date('d M Y, h:i A'); ?>
      </div>

      <div class="btn-row no-print">
        <button onclick="window.print()" class="btn btn-primary">🖨️ Download / Print PDF</button>
        <a href="restaurant.php" class="btn btn-outline">← Back to Restaurant</a>
      </div>
    </div>
  </div>

  <!-- Auto-print PDF on page load -->
  <script>
    window.onload = function() {
      setTimeout(function() {
        window.print();
      }, 800);
    };
  </script>

<?php else: ?>
  <div style="text-align: center; padding: 60px 40px; background: #251B15; border-radius: 12px; max-width: 500px;">
    <h1 style="color: #d32f2f; margin-bottom: 15px;">❌ Reservation Failed</h1>
    <p style="color: rgba(253,251,247,0.7); margin-bottom: 25px;">
      <?php echo isset($error_msg) ? htmlspecialchars($error_msg) : 'Please try again.'; ?>
    </p>
    <a href="restaurant.php" class="btn btn-outline">← Return to Restaurant</a>
  </div>
<?php endif; ?>
</body>
</html>

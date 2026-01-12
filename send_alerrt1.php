<?php
session_start();

$alert = "";
$step = "login";

// Handle phone number submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_mobile'])) {
    $mobile = trim($_POST['mobile']);
    if (!$mobile) {
        $alert = "Mobile number required";
    } else {
        $_SESSION['mobile'] = $mobile;
        $alert = "Thank you! Mobile number $mobile has been submitted.";
        $step = "payment";
    }
}

// Payment step
if ($step === "payment" && isset($_SESSION['mobile'])) {
    $upi_string = "upi://pay?pa=yourupi@bank&pn=BloodDonation&am=100&cu=INR&tn=Donation%20Support";
    $qr_url = "https://api.qrserver.com/v1/create-qr-code/?data=" . urlencode($upi_string) . "&size=300x300";
}
?>
<!doctype html>
<html lang="en">
<head>
  <title>Blood Donation — Mobile Submit</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background: linear-gradient(180deg,#f8f9fa 0%, #ffe9e9 100%);
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      font-family: Inter, system-ui, Arial;
    }
    .card { max-width:420px; width:100%; border:none; border-radius:1rem; box-shadow:0 10px 30px rgba(80,21,21,0.08); }
    .brand { font-weight:700; color:#dc3545; }
    .small-muted { font-size:0.85rem; color:#6c757d; }
  </style>
</head>
<body>
  <div class="card p-4">
    <div class="mb-3 text-center">
      <div class="brand">Blood Donation System</div>
      <div class="small-muted">Quick mobile submit for donors</div>
    </div>

    <?php if ($alert): ?>
      <div class="alert alert-info alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($alert) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <script>
        alert("<?= htmlspecialchars($alert) ?>");
      </script>
    <?php endif; ?>

    <?php if ($step === "login"): ?>
      <form method="post">
        <div class="mb-3">
          <label class="form-label small-muted">Mobile number</label>
          <input name="mobile" class="form-control form-control-lg" placeholder="Enter 10-digit mobile" maxlength="10">
        </div>
        <div class="d-grid gap-2 mb-3">
          <button type="submit" name="send_mobile" class="btn btn-danger btn-lg">Submit Mobile</button>
        </div>
      </form>
    <?php elseif ($step === "payment"): ?>
      <div class="text-center mb-3">
        <h4 class="mb-1">Donation — ₹100</h4>
        <div class="small-muted">Mobile: <strong><?= htmlspecialchars($_SESSION['mobile']) ?></strong></div>
      </div>
      <div class="d-flex justify-content-center mb-3">
        <img src="<?= $qr_url ?>" alt="UPI QR" class="img-fluid border rounded">
      </div>
      <div class="d-grid gap-2">
        <a href="<?= $upi_string ?>" class="btn btn-danger btn-lg">Pay via UPI app</a>
        <button class="btn btn-outline-secondary" onclick="alert('Payment submitted. Admin will verify shortly.')">I Paid — Submit</button>
      </div>
      <div class="mt-3 small-muted text-center">
        After clicking <strong>I Paid</strong>, the admin will verify the transaction manually.
      </div>
    <?php endif; ?>

    <footer class="mt-3 text-center small-muted">
      Built with ❤️ — Blood Donation System
    </footer>
  </div>
</body>
</html>

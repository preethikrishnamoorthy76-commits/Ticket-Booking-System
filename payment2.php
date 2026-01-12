<?php
session_start();

if (!isset($_SESSION['concert'])) {
    header("Location: 1concert.php");
    exit();
}

// Example: Setting user manually (in a real app this would come from login)
$_SESSION['user'] = [
    'name' => 'John Doe',
    'email' => 'john@example.com',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['payment_mode'], $_POST['total_amount'])) {
        $_SESSION['payment_mode'] = $_POST['payment_mode'];
        $_SESSION['total_amount'] = $_POST['total_amount'];
        $_SESSION['ticket_number'] = 'TICKET' . rand(1000, 9999);
        $_SESSION['booked_on'] = date('Y-m-d H:i:s');

        // Redirect to ticket page after successful form submission
        header("Location: ticket2.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Options</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #0e1621;
      color: white;
      display: flex;
      height: 100vh;
    }

    .sidebar {
      width: 250px;
      background-color: #1e293b;
      color: white;
      padding: 20px;
    }

    .sidebar h3 {
      font-size: 18px;
    }

    .sidebar button {
      display: block;
      margin-bottom: 10px;
      padding: 12px;
      width: 100%;
      background: #fff;
      color: #000;
      border: none;
      cursor: pointer;
      border-radius: 4px;
    }

    .content {
      flex: 1;
      padding: 30px;
      overflow-y: auto;
    }

    .hidden {
      display: none;
    }

    .upi-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 15px;
      margin-bottom: 30px;
    }

    .upi-option {
      display: flex;
      align-items: center;
      cursor: pointer;
    }

    .upi-option input[type="radio"] {
      margin-right: 15px;
    }

    .upi-option img {
      width: 40px;
      height: 40px;
      object-fit: contain;
      margin-right: 10px;
    }

    .upi-form-container {
      display: flex;
      justify-content: center;
      margin-top: 20px;
      width: 100%;
    }

    .upi-form {
      display: none;
      background: lightgray;
      color: black;
      padding: 20px;
      border-radius: 10px;
      width: 400px;
      text-align: center;
    }

    .upi-form input {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
    }

    .upi-form button {
      background-color: #f44336;
      color: lightgray;
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      font-weight: bold;
      cursor: pointer;
    }

    .card-form {
      background-color: lightgray;
      color: #000;
      padding: 20px;
      border-radius: 8px;
      width: 300px;
    }

    .card-form input {
      width: 100%;
      margin: 10px 0;
      padding: 8px;
    }

    .pay-button {
      background-color: #f73859;
      border: none;
      color: white;
      padding: 10px;
      width: 100%;
      font-size: 16px;
      cursor: pointer;
      border-radius: 4px;
    }

    .payment-container {
      display: flex;
      flex-direction: row;
      align-items: flex-start;
      gap: 20px;
      margin-top: 20px;
    }

    .payment-options {
      width: 250px; 
      flex-shrink: 0;
    }

    .payment-details {
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .main {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .upi-section {
      display: flex;
      gap: 50px;
      margin-top: 30px;
      justify-content: center;
      align-items: flex-start;
    }

    .upi-options {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .payment-box {
      background-color: #ccc;
      color: black;
      padding: 20px;
      border-radius: 8px;
      width: 300px;
      text-align: center;
    }

    .section {
      max-width: 500px;
      margin-top: 10px;
    }
    
.make-payment-btn {
    background-color: #f05050;
    color: white;
    border: none;
    border-radius: 5px;
    padding: 10px 20px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
    margin-top: 10px;
}

.make-payment-btn:hover {
    background-color: #d94444;
}
</style>

  </style>
</head>
<body>

<form id="paymentForm" name="paymentForm" method="post">
  <div class="payment-container">
    <div class="payment-options">
      <input type="hidden" name="payment_mode" id="payment_mode" value="" />
      <input type="hidden" name="total_amount" id="total_amount" value="500" />

      <div class="sidebar">
        <h3>Payment options</h3>
        <button type="button" onclick="showSection('upi')">Pay by any UPI App</button>
        <button type="button" onclick="showSection('card')">Debit/Credit Card</button>
        <button type="button" onclick="showSection('netbanking')">Net Banking</button>
      </div>
    </div>

    <div class="payment-details" id="payment-details">
      <!-- UPI Section -->
      <div id="upi" class="section">
        <h2><img src="upi.jpeg" height="24" alt="UPI Logo" /> Pay by any UPI App</h2>
        <div class="upi-grid">
          <label class="upi-option">
            <input type="radio" name="upi" value="Google Pay" onclick="showForm('google')" />
            <img src="gpay.webp" /> Google Pay
          </label>
          <label class="upi-option">
            <input type="radio" name="upi" value="Amazon Pay" onclick="showForm('amazon')" />
            <img src="amazonpay.jpeg" /> Amazon Pay UPI
          </label>
          <label class="upi-option">
            <input type="radio" name="upi" value="Paytm" onclick="showForm('paytm')" />
            <img src="paytm.jpeg" /> Paytm
          </label>
          <label class="upi-option">
            <input type="radio" name="upi" value="PhonePe" onclick="showForm('phonepe')" />
            <img src="phonepe.jpeg" /> PhonePe
          </label>
        </div>

        <!-- UPI Forms Centered Below -->
        <div class="upi-form-container">
          <div id="google-form" class="upi-form">
            <h3>Google Pay</h3>
            <input type="text" placeholder="Enter mobile number" />
            <button type="button" onclick="submitPayment('Google Pay')">Make Payment</button>
          </div>
          <div id="amazon-form" class="upi-form">
            <h3>Amazon Pay</h3>
            <input type="text" placeholder="Enter mobile number" />
            <button type="button" onclick="submitPayment('Amazon Pay')">Make Payment</button>
          </div>
          <div id="paytm-form" class="upi-form">
            <h3>Paytm</h3>
            <input type="text" placeholder="Enter mobile number" />
            <button type="button" onclick="submitPayment('Paytm')">Make Payment</button>
          </div>
          <div id="phonepe-form" class="upi-form">
            <h3>PhonePe</h3>
            <input type="text" placeholder="Enter mobile number" />
            <button type="button" onclick="submitPayment('PhonePe')">Make Payment</button>
          </div>
        </div>
      </div>

      <!-- Card Section -->
      <div id="card" class="section hidden">
        <h2>Enter your Card details</h2>
        <div class="card-form">
          <input type="text" placeholder="Card Number" />
          <input type="text" placeholder="Name on Card" />
          <input type="text" placeholder="Expiry MM/YY" />
          <input type="text" placeholder="CVV" />
          <button type="button" onclick="submitPayment('Card')" class="make-payment-btn">Make Payment</button>
        </div>
      </div>

      <!-- Net Banking Section -->
      <div id="netbanking" class="section hidden">
        <h2>Net Banking</h2>
        <div class="card-form">
          <select>
            <option>Select Bank</option>
            <option>SBI</option>
            <option>HDFC</option>
            <option>ICICI</option>
          </select>
          <input type="text" placeholder="Account Number" />
          <input type="text" placeholder="IFSC Code" />
          <button type="button" onclick="submitPayment('Net Banking')" class="make-payment-btn">Make Payment</button>
        </div>
      </div>
    </div> <!-- /payment-details -->
  </div> <!-- /payment-container -->
</form>

<script>
function showSection(sectionId) {
  document.querySelectorAll('.section').forEach(sec => sec.classList.add('hidden'));
  document.getElementById(sectionId).classList.remove('hidden');
}

function showForm(provider) {
  document.querySelectorAll('.upi-form').forEach(f => f.style.display = 'none');
  const selected = document.getElementById(provider + '-form');
  if (selected) selected.style.display = 'block';
}

function submitPayment(mode) {
  document.getElementById('payment_mode').value = mode;
  document.getElementById('paymentForm').submit();  // Triggers form submission
}
</script>

</body>
</html>

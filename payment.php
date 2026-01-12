
<?php
session_start();

if (isset($_GET['seats'])) {
    $_SESSION['selected_seats'] = explode(',', $_GET['seats']); // Store seats as array
    $_SESSION['seat_count'] = count($_SESSION['selected_seats']);

    // Optional: only store seat price if it's also passed or calculated earlier
    if (isset($_GET['seat_price'])) {
        $_SESSION['seat_price'] = $_GET['seat_price'];
    }

    // Store total amount from GET
    if (isset($_GET['total'])) {
        $_SESSION['total_amount'] = $_GET['total'];
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Options</title>
  <!--<script>
    function makePayment(method = 'Unknown') {
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = 'ticket.php';

      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = 'payment_method';
      input.value = method;

      form.appendChild(input);
      document.body.appendChild(form);
      form.submit();
    }

    function showSection(sectionId) {
      document.querySelectorAll('.section').forEach(sec => sec.classList.add('hidden'));
      document.getElementById(sectionId).classList.remove('hidden');

      const upiForms = document.querySelectorAll('.upi-form');
      upiForms.forEach(f => f.style.display = 'none');
    }

    function showForm(provider) {
      const forms = document.querySelectorAll('.upi-form');
      forms.forEach(form => form.style.display = 'none');

      const selectedForm = document.getElementById(provider + '-form');
      if (selectedForm) {
        selectedForm.style.display = 'block';
      }
    }
  </script>
-->
  <style>
    /* Add your existing styles here */
    .hidden { display: none; }
    body { font-family: Arial; color: white; background: #0e1621; margin: 0; padding: 0; display: flex; height: 100vh; }
    .sidebar { width: 250px; background: #1e293b; padding: 20px; }
    .sidebar h3 { font-size: 18px; }
    .sidebar button { display: block; width: 100%; margin-bottom: 10px; padding: 10px; border: none; background: white; color: black; border-radius: 5px; cursor: pointer; }
    .content { flex: 1; padding: 30px; overflow-y: auto; }
    .upi-form, .card-form { background: lightgray; color: black; padding: 20px; border-radius: 8px; width: 300px; margin: auto; }
    .upi-form input, .card-form input, .card-form select { width: 100%; margin: 8px 0; padding: 8px; }
    .upi-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 30px; }
    .upi-option { display: flex; align-items: center; }
    .upi-option img { width: 40px; height: 40px; margin-right: 10px; }
    button { background: #f44336; color: white; border: none; padding: 10px; border-radius: 4px; cursor: pointer; }
  </style>
</head>
<body>

<div class="sidebar">
  <h3>Payment options</h3>
  <button onclick="showSection('upi')">Pay by any UPI App</button>
  <button onclick="showSection('card')">Debit/Credit Card</button>
  <button onclick="showSection('netbanking')">Net Banking</button>
</div>

<div class="content">
  <div id="upi" class="section">
    <h2>Pay by any UPI App</h2>
    <div class="upi-grid">
      <label class="upi-option"><input type="radio" name="upi" onclick="showForm('google')"><img src="gpay.webp">Google Pay</label>
      <label class="upi-option"><input type="radio" name="upi" onclick="showForm('amazon')"><img src="amazonpay.jpeg">Amazon Pay</label>
      <label class="upi-option"><input type="radio" name="upi" onclick="showForm('paytm')"><img src="paytm.jpeg">Paytm</label>
      <label class="upi-option"><input type="radio" name="upi" onclick="showForm('phonepe')"><img src="phonepe.jpeg">PhonePe</label>
    </div>

    <div id="google-form" class="upi-form" style="display: none;">
      <h3>Google Pay</h3>
      <input type="text" placeholder="Mobile number">
      <button onclick="makePayment('Google Pay')">Make Payment</button>
    </div>

    <div id="amazon-form" class="upi-form" style="display: none;">
      <h3>Amazon Pay</h3>
      <input type="text" placeholder="Mobile number">
      <button onclick="makePayment('Amazon Pay')">Make Payment</button>
    </div>

    <div id="paytm-form" class="upi-form" style="display: none;">
      <h3>Paytm</h3>
      <input type="text" placeholder="Mobile number">
      <button onclick="makePayment('Paytm')">Make Payment</button>
    </div>

    <div id="phonepe-form" class="upi-form" style="display: none;">
      <h3>PhonePe</h3>
      <input type="text" placeholder="Mobile number">
      <button onclick="makePayment('PhonePe')">Make Payment</button>
    </div>
  </div>

  <div id="card" class="section hidden">
    <h2>Card Payment</h2>
    <div class="card-form">
      <input type="text" placeholder="Card Number">
      <input type="text" placeholder="Name on Card">
      <input type="text" placeholder="MM">
      <input type="text" placeholder="YY">
      <input type="text" placeholder="CVV">
      <button onclick="makePayment('Card')">Make Payment</button>
    </div>
  </div>

  <div id="netbanking" class="section hidden">
    <h2>Net Banking</h2>
    <div class="card-form">
      <select><option>--Select Bank--</option><option>SBI</option><option>HDFC</option></select>
      <input type="text" placeholder="Account Number">
      <input type="text" placeholder="IFSC Code">
      <button onclick="makePayment('Net Banking')">Make Payment</button>
    </div>
  </div>
</div>

<script>
    function makePayment(method = 'Unknown') {
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = 'ticket.php';

      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = 'payment_method';
      input.value = method;

      form.appendChild(input);
      document.body.appendChild(form);
      form.submit();
    }

    function showSection(sectionId) {
      document.querySelectorAll('.section').forEach(sec => sec.classList.add('hidden'));
      document.getElementById(sectionId).classList.remove('hidden');

      const upiForms = document.querySelectorAll('.upi-form');
      upiForms.forEach(f => f.style.display = 'none');
    }

    function showForm(provider) {
      const forms = document.querySelectorAll('.upi-form');
      forms.forEach(form => form.style.display = 'none');

      const selectedForm = document.getElementById(provider + '-form');
      if (selectedForm) {
        selectedForm.style.display = 'block';
      }
    }
  </script>
</body>
</html>

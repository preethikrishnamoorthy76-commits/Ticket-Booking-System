
<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    echo "Unauthorized access.";
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM booking_history WHERE user_id = ? ORDER BY booking_date DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking History</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #111; color: #fff; }
        .booking { background: #222; padding: 15px; margin-bottom: 15px; border-radius: 10px; }
        .booking strong { color: #0f0; }
        .booking small { color: #aaa; }
        .ticket-link a { color: #0af; text-decoration: underline; }
    </style>
</head>
<body>
    <h2>Your Booking History</h2>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='booking'>";
            echo "<strong>" . ucfirst($row['event_type']) . ":</strong> " . htmlspecialchars($row['event_name']) . "<br>";
            echo "<small>📅 Booked on: " . htmlspecialchars($row['booking_date']) . "</small><br>";
            if (!empty($row['ticket_file']) && $row['ticket_file'] !== 'N/A') {
                echo "<div class='ticket-link'>📄 <a href='" . htmlspecialchars($row['ticket_file']) . "' target='_blank'>Download Ticket</a></div>";
            }
            echo "</div>";
        }
    } else {
        echo "<p>No bookings found.</p>";
    }
    ?>
</body>
</html>

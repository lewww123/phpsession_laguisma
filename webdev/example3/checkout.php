<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Ticket Checkout</title>
</head>
<body>

<h2>Your Reserved Seats</h2>

<?php
if(!isset($_SESSION['reserved_seats']) || count($_SESSION['reserved_seats']) === 0) {
    echo "<p>No seats reserved.</p>";
} else {
    echo "<ul>";
    foreach ($_SESSION['reserved_seats'] as $seat) {
        echo "<li>Seat: $seat</li>";
    }
    echo "</ul>";
}
?>

<a href="clear.php">Cancel Reservation</a> |
<a href="seat.php">Back</a>

</body>
</html>

<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Ticket Seat Selection</title>
    <style>
        .seat { 
            padding: 10px; 
            margin: 5px; 
            border: 1px solid black; 
            display: inline-block; 
            cursor: pointer; 
        }
        .selected {
            background: orange;
            color: white;
        }
    </style>
</head>
<body>

<h2>Select Your Seats</h2>

<?php
$seats = ["A1", "A2", "A3", "A4", "A5"];

echo "<div>";
foreach ($seats as $seat) {
    $class = (isset($_SESSION['reserved_seats']) && in_array($seat, $_SESSION['reserved_seats'])) 
        ? "seat selected" 
        : "seat";
    
    echo "<a href='reserve.php?seat=$seat' class='$class'>$seat</a>";
}
echo "</div>";
?>

<br><br>
<a href="checkout.php">Proceed to Checkout</a> |
<a href="clear.php">Clear Reservation</a>

</body>
</html>

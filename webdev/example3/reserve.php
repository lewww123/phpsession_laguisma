<?php
session_start();

if(!isset($_SESSION['reserved_seats'])) {
    $_SESSION['reserved_seats'] = [];
}

if(isset($_GET['seat'])) {
    $seat = $_GET['seat'];

    if(!in_array($seat, $_SESSION['reserved_seats'])) {
        $_SESSION['reserved_seats'][] = $seat;
    }
}

header("Location: seat.php");
exit();

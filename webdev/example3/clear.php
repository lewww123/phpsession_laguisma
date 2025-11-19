<?php
session_start();
unset($_SESSION['reserved_seats']);

header("Location: seat.php");
exit();

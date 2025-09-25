<?php
include 'db.php';

$contact_number = $_GET['contact_number'];

$conn->query("DELETE FROM customers WHERE contact_number=$contact_number");

header("Location: index.php");
exit();

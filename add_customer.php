<?php include 'db.php'; ?>

<?php
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $contact = $_POST['contact_number'];
    $district = $_POST['district'];

    $stmt = $conn->prepare("INSERT INTO customers (title, first_name, last_name, contact_number, district) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $title, $first_name, $last_name, $contact, $district);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
</head>
<body bgcolor = "pink">
    <center>
    <h2>Register Customer</h2><br><br>
    <form method="POST" action="">
        <label>Title:</label>
        <select name="title" required>
            <option value="">Select</option>
            <option>Mr</option>
            <option>Mrs</option>
            <option>Miss</option>
            <option>Dr</option>
        </select><br><br><br>

        <label>First Name:</label>
        <input type="text" name="first_name" required><br><br><br>

        <label>Last Name:</label>
        <input type="text" name="last_name" required><br><br><br>

        <label>Contact Number:</label>
        <input type="text" name="contact_number" pattern="[0-9]{10}" required><br><br><br>

        <label>District:</label>
        <input type="text" name="district" required><br><br><br>

        <input type="submit" value="Register">
    </form>
    <br><br>
    <a href="index.php">Back to List</a>
</center>
</body>
</html>

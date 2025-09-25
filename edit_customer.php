<?php include 'db.php'; ?>

<?php
$contact_number = $_GET['contact_number'];
$result = $conn->query("SELECT * FROM customers WHERE contact_number=$contact_number");
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $contact = $_POST['contact_number'];
    $district = $_POST['district'];

    $stmt = $conn->prepare("UPDATE customers SET title=?, first_name=?, last_name=?, contact_number=?, district=? WHERE contact_number=?");
    $stmt->bind_param($title, $first, $last, $contact, $district);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
</head>
<body bgcolor = "pink">
    <h2>Edit Customer</h2>
    <form method="POST">
        <label>Title:</label>
        <select name="title" required>
            <option <?= $row['title'] == 'Mr' ? 'selected' : '' ?>>Mr</option>
            <option <?= $row['title'] == 'Mrs' ? 'selected' : '' ?>>Mrs</option>
            <option <?= $row['title'] == 'Miss' ? 'selected' : '' ?>>Miss</option>
            <option <?= $row['title'] == 'Dr' ? 'selected' : '' ?>>Dr</option>
        </select><br><br>

        <label>First Name:</label>
        <input type="text" name="first_name" value="<?= $row['first_name'] ?>" required><br><br>

        <label>Last Name:</label>
        <input type="text" name="last_name" value="<?= $row['last_name'] ?>" required><br><br>

        <label>Contact Number:</label>
        <input type="text" name="contact_number" value="<?= $row['contact_number'] ?>" pattern="[0-9]{10}" required><br><br>

        <label>District:</label>
        <input type="text" name="district" value="<?= $row['district'] ?>" required><br><br>

        <input type="submit" value="Update">
    </form>
    <br>
    <a href="index.php">Back</a>
</body>
</html>

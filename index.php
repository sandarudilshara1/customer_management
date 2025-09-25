<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer List</title>
</head>
<body bgcolor = "pink">
    <center>
    <h1>Customer List</h1>
    <br>

    <form method="GET" action="">
        <input type="text" name="search" placeholder="Search by name/district...">
        <input type="submit" value="Search">
    </form>
    <br><br>

    <a href="add_customer.php"> + Add Customer </a>
    <br><br><br>

    <table border="2" cellpadding="10">
        <tr>
            <th>Title</th>
            <th>Name</th>
            <th>Contact</th>
            <th>District</th>
            <th>Actions</th>
        </tr>

        <?php
        $where = "";
        if (!empty($_GET['search'])) {
            $search = $conn->real_escape_string($_GET['search']);
            $where = "WHERE first_name LIKE '%$search%' OR last_name LIKE '%$search%' OR district LIKE '%$search%'";
        }


        $result = $conn->query("SELECT * FROM customers $where ORDER BY contact_number DESC");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['title']}</td>
                    <td>{$row['first_name']} {$row['last_name']}</td>
                    <td>{$row['contact_number']}</td>
                    <td>{$row['district']}</td>
                    <td>
                        <a href='edit_customer.php?contact_number={$row['contact_number']}'>Edit</a> |
                        <a href='delete_customer.php?contact_number={$row['contact_number']}' onclick=\"return confirm('Are you sure?')\">Delete</a>
                    </td>
                </tr>";
        }
        ?>
    </table>
    </center>
</body>
</html>

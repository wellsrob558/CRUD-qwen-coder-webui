<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $phone_number = $_POST['phone_number'];
        $instagram = $_POST['instagram'];

        $servername = "localhost";
        $username = "root";
        $password = "admin";
        $dbname = "crrd";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "UPDATE users SET name = '$name', phone_number = '$phone_number', instagram = '$instagram' WHERE id = $id";

        if ($conn->query($sql) === TRUE) {
            echo "Record updated successfully";
        } else {
            echo "Error updating record: " . $conn->error;
        }

        $conn->close();
    } else {
        $id = $_GET['id'];

      $servername = "localhost";
        $username = "root";
        $password = "admin";
        $dbname = "crrd";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT * FROM users WHERE id = $id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "<h2>Update Form</h2>
            <link rel='stylesheet' href='style.css'>
            <form action='update.php' method='post'>
                <input type='hidden' name='id' value='" . $row["id"] . "'>
                <label for='name'>Name:</label>
                <input type='text' id='name' name='name' value='" . $row["name"] . "' required><br><br>

                <label for='phone_number'>Phone Number:</label>
                <input type='text' id='phone_number' name='phone_number' value='" . $row["phone_number"] . "' required><br><br>

                <label for='instagram'>Instagram:</label>
                <input type='text' id='instagram' name='instagram' value='" . $row["instagram"] . "' required><br><br>

                <input type='submit' value='Update'>
            </form>";
        } else {
            echo "0 results";
        }

        $conn->close();
    }
?>
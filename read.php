<?php
     $servername = "localhost";
    $username = "root";
    $password = "admin";
    $dbname = "crrd";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM users";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["id"]. "</td>
                    <td>" . $row["name"]. "</td>
                    <td>" . $row["phone_number"]. "</td>
                    <td>" . $row["instagram"]. "</td>
                    <td>
                        <a href='update.php?id=" . $row["id"] . "'>Update</a>
                        <a href='delete.php?id=" . $row["id"] . "'>Delete</a>
                    </td>
                  </tr>";
        }
    } else {
        echo "0 results";
    }

    $conn->close();
?>
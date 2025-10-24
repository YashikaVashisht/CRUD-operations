<?php
include_once __DIR__ . '/../db.php';

$sql = "SELECT * FROM tbl_employee";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>
            <tr>
              <th><input type='checkbox' id='selectAll'></th>
              <th>ID</th>
              <th>Name</th>
              <th>Mobile</th>
              <th>Department</th>
              <th>Address</th>
              <th>Alternate Mobile</th>
              <th>Email ID</th>
              <th>Photo</th>
              <th>Actions</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        $json = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
        $photoHtml = $row['photo']
            ? "<img src='uploads/{$row['photo']}' width='50' height='50' style='object-fit:cover;'>"
            : "No Photo";

        echo "<tr>
                <td><input type='checkbox' class='empCheckbox' value='{$row['id']}'></td>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['mobile']}</td>
                <td>{$row['dept']}</td>
                <td>{$row['address']}</td>
                <td>{$row['alternate_mobile']}</td>
                <td>{$row['email_id']}</td>
                <td>$photoHtml</td>
                <td><button class='editBtn' data-emp='$json'>Edit</button></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
}
$conn->close();
?>

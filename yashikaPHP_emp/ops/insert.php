<?php
include_once __DIR__ . '/../db.php';

$name = $_POST['name'];
$mobile = $_POST['mobile'];
$dept = $_POST['dept'];
$address = $_POST['address'];
$alternate_mobile = $_POST['alternate_mobile'];
$email_id = $_POST['email_id'];
$status = $_POST['status'];
$created_date = $_POST['created_date'];

$photo = null;
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
    $targetDir = __DIR__ . '/../uploads/';
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
    $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
    $targetPath = $targetDir . $fileName;
    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetPath)) {
        $photo = $fileName;
    }
}

$sql = "INSERT INTO tbl_employee (name, mobile, dept, address, alternate_mobile, email_id, status, created_date, photo)
        VALUES ('$name', '$mobile', '$dept', '$address', '$alternate_mobile', '$email_id', '$status', '$created_date', '$photo')";

if ($conn->query($sql)) {
    echo "✅ Employee inserted successfully!";
} else {
    echo "❌ Error: " . $conn->error;
}
$conn->close();
?>

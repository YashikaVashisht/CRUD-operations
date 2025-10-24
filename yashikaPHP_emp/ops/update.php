<?php
include_once __DIR__ . '/../db.php';

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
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

    if ($photo) {
        $sql = "UPDATE tbl_employee SET 
                name='$name', mobile='$mobile', dept='$dept', address='$address',
                alternate_mobile='$alternate_mobile', email_id='$email_id',
                status='$status', created_date='$created_date', photo='$photo'
                WHERE id=$id";
    } else {
        $sql = "UPDATE tbl_employee SET 
                name='$name', mobile='$mobile', dept='$dept', address='$address',
                alternate_mobile='$alternate_mobile', email_id='$email_id',
                status='$status', created_date='$created_date'
                WHERE id=$id";
    }

    if ($conn->query($sql)) {
        echo "✅ Employee updated successfully!";
    } else {
        echo "❌ Update failed: " . $conn->error;
    }
} else {
    echo "❌ No employee ID provided.";
}

$conn->close();
?>

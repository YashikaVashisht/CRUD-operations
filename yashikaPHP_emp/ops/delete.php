<?php
include_once __DIR__ . '/../db.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $stmt = $conn->prepare("DELETE FROM tbl_employee WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "✅ Employee with ID $id deleted successfully!";
    } else {
        echo "❌ Error deleting record: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "❌ No ID received.";
}
$conn->close();
?>

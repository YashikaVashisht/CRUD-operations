<?php
include_once __DIR__ . '/../db.php';

if (isset($_POST['ids']) && is_array($_POST['ids'])) {
    $ids = array_map('intval', $_POST['ids']);
    $idList = implode(',', $ids);

    $sql = "DELETE FROM tbl_employee WHERE id IN ($idList)";

    if ($conn->query($sql)) {
        echo "✅ Selected employees deleted successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
} else {
    echo "❌ No employee IDs received.";
}
$conn->close();
?>

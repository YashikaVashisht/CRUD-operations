<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'insert':
            include 'ops/insert.php';
            break;
        case 'fetch':
            include 'ops/fetch.php';
            break;
        case 'delete':
            include 'ops/delete.php';
            break;
        case 'delete_multiple':
            include 'ops/delete_multiple.php';
            break;
        case 'update':
            include 'ops/update.php';
            break;
        default:
            echo "Invalid action.";
            break; 
    }
} else {
    echo "No action received.";
}
?>

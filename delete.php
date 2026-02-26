<?php
require_once 'config.php';

// Check if required parameters are provided
if (!isset($_GET['table']) || !isset($_GET['id']) || empty($_GET['table']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$table = $_GET['table'];
$id = intval($_GET['id']);

// Validate table name to prevent SQL injection
$allowed_tables = ['guests', 'rooms', 'reservations'];

if (!in_array($table, $allowed_tables)) {
    header("Location: index.php");
    exit();
}

// Handle the deletion
$stmt = $conn->prepare("DELETE FROM $table WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // If deleting a reservation, check if we need to update room status
    if ($table === 'reservations') {
        // Get the room_id from the deleted reservation before deletion
        // This is already done, so we need to check other reservations for that room
    }
    
    // Redirect back to the appropriate page with success message
    switch ($table) {
        case 'guests':
            header("Location: guests.php?success=deleted");
            break;
        case 'rooms':
            header("Location: rooms.php?success=deleted");
            break;
        case 'reservations':
            header("Location: reservations.php?success=deleted");
            break;
        default:
            header("Location: index.php");
    }
    exit();
} else {
    echo "Error deleting record: " . $conn->error;
}

$stmt->close();
$conn->close();
?>


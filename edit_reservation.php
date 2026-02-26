<?php
require_once 'config.php';

$message = '';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: reservations.php");
    exit();
}

$id = intval($_GET['id']);

// Get reservation data
$stmt = $conn->prepare("SELECT * FROM reservations WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: reservations.php");
    exit();
}

$reservation = $result->fetch_assoc();
$stmt->close();

// Get guests for dropdown
$guests = $conn->query("SELECT * FROM guests ORDER BY first_name, last_name");

// Get all rooms for dropdown
$rooms = $conn->query("SELECT * FROM rooms ORDER BY room_number");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guest_id = intval($_POST['guest_id']);
    $room_id = intval($_POST['room_id']);
    $check_in_date = $_POST['check_in_date'];
    $check_out_date = $_POST['check_out_date'];
    $status = $_POST['status'];
    
    // Validation
    $errors = [];
    if (empty($guest_id)) $errors[] = "Please select a guest";
    if (empty($room_id)) $errors[] = "Please select a room";
    if (empty($check_in_date)) $errors[] = "Check-in date is required";
    if (empty($check_out_date)) $errors[] = "Check-out date is required";
    
    if ($check_in_date >= $check_out_date) {
        $errors[] = "Check-out date must be after check-in date";
    }
    
    if (empty($errors)) {
        // Get old room_id to update room status
        $old_room_id = $reservation['room_id'];
        
        $stmt = $conn->prepare("UPDATE reservations SET guest_id = ?, room_id = ?, check_in_date = ?, check_out_date = ?, status = ? WHERE id = ?");
        $stmt->bind_param("iisssi", $guest_id, $room_id, $check_in_date, $check_out_date, $status, $id);
        
        if ($stmt->execute()) {
            // If room changed, update both old and new room status
            if ($old_room_id != $room_id) {
                // Make old room available
                $update_old = $conn->prepare("UPDATE rooms SET status = 'available' WHERE id = ?");
                $update_old->bind_param("i", $old_room_id);
                $update_old->execute();
                $update_old->close();
                
                // Make new room occupied
                $update_new = $conn->prepare("UPDATE rooms SET status = 'occupied' WHERE id = ?");
                $update_new->bind_param("i", $room_id);
                $update_new->execute();
                $update_new->close();
            } else {
                // If status is cancelled or completed, make room available
                if ($status === 'cancelled' || $status === 'completed') {
                    $update_room = $conn->prepare("UPDATE rooms SET status = 'available' WHERE id = ?");
                    $update_room->bind_param("i", $room_id);
                    $update_room->execute();
                    $update_room->close();
                } elseif ($status === 'confirmed') {
                    // Make room occupied
                    $update_room = $conn->prepare("UPDATE rooms SET status = 'occupied' WHERE id = ?");
                    $update_room->bind_param("i", $room_id);
                    $update_room->execute();
                    $update_room->close();
                }
            }
            
            header("Location: reservations.php?success=1");
            exit();
        } else {
            $message = '<div class="alert alert-error">Error: ' . $conn->error . '</div>';
        }
        $stmt->close();
    } else {
        $message = '<div class="alert alert-error">' . implode('<br>', $errors) . '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Reservation - Hotel Reservation System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🏨 Hotel Reservation System</h1>
            <p>Manage your hotel operations efficiently</p>
        </header>
        
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="guests.php">Guests</a>
            <a href="rooms.php">Rooms</a>
            <a href="reservations.php">Reservations</a>
        </nav>
        
        <main>
            <h2>Edit Reservation</h2>
            
            <?php echo $message; ?>
            
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label for="guest_id">Select Guest *</label>
                        <select id="guest_id" name="guest_id" required>
                            <option value="">Select a Guest</option>
                            <?php while ($guest = $guests->fetch_assoc()): ?>
                                <option value="<?php echo $guest['id']; ?>" <?php echo ($reservation['guest_id'] == $guest['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($guest['first_name'] . ' ' . $guest['last_name'] . ' - ' . $guest['email']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="room_id">Select Room *</label>
                        <select id="room_id" name="room_id" required>
                            <option value="">Select a Room</option>
                            <?php while ($room = $rooms->fetch_assoc()): ?>
                                <option value="<?php echo $room['id']; ?>" data-price="<?php echo $room['price_per_night']; ?>" <?php echo ($reservation['room_id'] == $room['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($room['room_number'] . ' - ' . $room['room_type'] . ' ($' . $room['price_per_night'] . '/night)'); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="check_in_date">Check-in Date *</label>
                        <input type="date" id="check_in_date" name="check_in_date" required value="<?php echo htmlspecialchars($reservation['check_in_date']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="check_out_date">Check-out Date *</label>
                        <input type="date" id="check_out_date" name="check_out_date" required value="<?php echo htmlspecialchars($reservation['check_out_date']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="pending" <?php echo ($reservation['status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo ($reservation['status'] === 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="cancelled" <?php echo ($reservation['status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                            <option value="completed" <?php echo ($reservation['status'] === 'completed') ? 'selected' : ''; ?>>Completed</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">✅ Update Reservation</button>
                        <a href="reservations.php" class="btn btn-danger">❌ Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>


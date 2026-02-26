<?php
require_once 'config.php';

$message = '';

// Get guests for dropdown
$guests = $conn->query("SELECT * FROM guests ORDER BY first_name, last_name");

// Get available rooms for dropdown
$rooms = $conn->query("SELECT * FROM rooms WHERE status = 'available' ORDER BY room_number");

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
        $stmt = $conn->prepare("INSERT INTO reservations (guest_id, room_id, check_in_date, check_out_date, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $guest_id, $room_id, $check_in_date, $check_out_date, $status);
        
        if ($stmt->execute()) {
            // Update room status to occupied
            $update_room = $conn->prepare("UPDATE rooms SET status = 'occupied' WHERE id = ?");
            $update_room->bind_param("i", $room_id);
            $update_room->execute();
            $update_room->close();
            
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
    <title>Add New Reservation - Hotel Reservation System</title>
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
            <h2>Add New Reservation</h2>
            
            <?php echo $message; ?>
            
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label for="guest_id">Select Guest *</label>
                        <select id="guest_id" name="guest_id" required>
                            <option value="">Select a Guest</option>
                            <?php while ($guest = $guests->fetch_assoc()): ?>
                                <option value="<?php echo $guest['id']; ?>" <?php echo (isset($_POST['guest_id']) && $_POST['guest_id'] == $guest['id']) ? 'selected' : ''; ?>>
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
                                <option value="<?php echo $room['id']; ?>" data-price="<?php echo $room['price_per_night']; ?>" <?php echo (isset($_POST['room_id']) && $_POST['room_id'] == $room['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($room['room_number'] . ' - ' . $room['room_type'] . ' ($' . $room['price_per_night'] . '/night)'); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="check_in_date">Check-in Date *</label>
                        <input type="date" id="check_in_date" name="check_in_date" required value="<?php echo isset($_POST['check_in_date']) ? htmlspecialchars($_POST['check_in_date']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="check_out_date">Check-out Date *</label>
                        <input type="date" id="check_out_date" name="check_out_date" required value="<?php echo isset($_POST['check_out_date']) ? htmlspecialchars($_POST['check_out_date']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="pending" <?php echo (isset($_POST['status']) && $_POST['status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo (isset($_POST['status']) && $_POST['status'] === 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="cancelled" <?php echo (isset($_POST['status']) && $_POST['status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">✅ Create Reservation</button>
                        <a href="reservations.php" class="btn btn-danger">❌ Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>


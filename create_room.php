<?php
require_once 'config.php';

$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_number = trim($_POST['room_number']);
    $room_type = trim($_POST['room_type']);
    $price_per_night = floatval($_POST['price_per_night']);
    $status = $_POST['status'];
    
    // Validation
    $errors = [];
    if (empty($room_number)) $errors[] = "Room number is required";
    if (empty($room_type)) $errors[] = "Room type is required";
    if ($price_per_night <= 0) $errors[] = "Price per night must be greater than 0";
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO rooms (room_number, room_type, price_per_night, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $room_number, $room_type, $price_per_night, $status);
        
        if ($stmt->execute()) {
            header("Location: rooms.php?success=1");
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
    <title>Add New Room - Hotel Reservation System</title>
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
            <h2>Add New Room</h2>
            
            <?php echo $message; ?>
            
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label for="room_number">Room Number *</label>
                        <input type="text" id="room_number" name="room_number" required placeholder="e.g., 101, 202A" value="<?php echo isset($_POST['room_number']) ? htmlspecialchars($_POST['room_number']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="room_type">Room Type *</label>
                        <select id="room_type" name="room_type" required>
                            <option value="">Select Room Type</option>
                            <option value="Standard" <?php echo (isset($_POST['room_type']) && $_POST['room_type'] === 'Standard') ? 'selected' : ''; ?>>Standard</option>
                            <option value="Deluxe" <?php echo (isset($_POST['room_type']) && $_POST['room_type'] === 'Deluxe') ? 'selected' : ''; ?>>Deluxe</option>
                            <option value="Suite" <?php echo (isset($_POST['room_type']) && $_POST['room_type'] === 'Suite') ? 'selected' : ''; ?>>Suite</option>
                            <option value="Family Room" <?php echo (isset($_POST['room_type']) && $_POST['room_type'] === 'Family Room') ? 'selected' : ''; ?>>Family Room</option>
                            <option value="Single" <?php echo (isset($_POST['room_type']) && $_POST['room_type'] === 'Single') ? 'selected' : ''; ?>>Single</option>
                            <option value="Double" <?php echo (isset($_POST['room_type']) && $_POST['room_type'] === 'Double') ? 'selected' : ''; ?>>Double</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="price_per_night">Price Per Night ($) *</label>
                        <input type="number" id="price_per_night" name="price_per_night" required min="0" step="0.01" value="<?php echo isset($_POST['price_per_night']) ? htmlspecialchars($_POST['price_per_night']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="available" <?php echo (isset($_POST['status']) && $_POST['status'] === 'available') ? 'selected' : ''; ?>>Available</option>
                            <option value="occupied" <?php echo (isset($_POST['status']) && $_POST['status'] === 'occupied') ? 'selected' : ''; ?>>Occupied</option>
                            <option value="maintenance" <?php echo (isset($_POST['status']) && $_POST['status'] === 'maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">✅ Create Room</button>
                        <a href="rooms.php" class="btn btn-danger">❌ Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>


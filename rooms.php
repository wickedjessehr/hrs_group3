<?php
require_once 'config.php';

$message = '';

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM rooms WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Room deleted successfully!</div>';
    } else {
        $message = '<div class="alert alert-error">Error deleting room!</div>';
    }
    $stmt->close();
}

// Get search query
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Get all rooms with search
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM rooms WHERE room_number LIKE ? OR room_type LIKE ? ORDER BY created_at DESC");
    $search_param = "%$search%";
    $stmt->bind_param("ss", $search_param, $search_param);
    $stmt->execute();
    $rooms = $stmt->get_result();
} else {
    $rooms = $conn->query("SELECT * FROM rooms ORDER BY created_at DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms Management - Hotel Reservation System</title>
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
            <a href="rooms.php" class="active">Rooms</a>
            <a href="reservations.php">Reservations</a>
        </nav>
        
        <main>
            <h2>Rooms Management</h2>
            
            <?php echo $message; ?>
            
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
                <a href="create_room.php" class="btn btn-primary">➕ Add New Room</a>
                
                <form method="GET" style="display: flex; gap: 10px; flex: 1; max-width: 400px;">
                    <input type="text" name="search" placeholder="Search rooms..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if ($search): ?>
                        <a href="rooms.php" class="btn btn-secondary">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <?php if ($rooms->num_rows > 0): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Room Number</th>
                                <th>Room Type</th>
                                <th>Price/Night</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $rooms->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['room_number']); ?></td>
                                    <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                                    <td>$<?php echo number_format($row['price_per_night'], 2); ?></td>
                                    <td><span class="status status-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="edit_room.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this room?')">🗑️ Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No rooms found</h3>
                    <p>Add your first room to get started</p>
                    <a href="create_room.php" class="btn btn-primary" style="margin-top: 15px;">Add Room</a>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>


<?php
require_once 'config.php';

$message = '';

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM reservations WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Reservation deleted successfully!</div>';
    } else {
        $message = '<div class="alert alert-error">Error deleting reservation!</div>';
    }
    $stmt->close();
}

// Get search query
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Get all reservations with search
if ($search) {
    $stmt = $conn->prepare("
        SELECT r.*, g.first_name, g.last_name, g.email, ro.room_number, ro.room_type, ro.price_per_night
        FROM reservations r
        JOIN guests g ON r.guest_id = g.id
        JOIN rooms ro ON r.room_id = ro.id
        WHERE g.first_name LIKE ? OR g.last_name LIKE ? OR ro.room_number LIKE ?
        ORDER BY r.created_at DESC
    ");
    $search_param = "%$search%";
    $stmt->bind_param("sss", $search_param, $search_param, $search_param);
    $stmt->execute();
    $reservations = $stmt->get_result();
} else {
    $reservations = $conn->query("
        SELECT r.*, g.first_name, g.last_name, g.email, ro.room_number, ro.room_type, ro.price_per_night
        FROM reservations r
        JOIN guests g ON r.guest_id = g.id
        JOIN rooms ro ON r.room_id = ro.id
        ORDER BY r.created_at DESC
    ");
}

// Calculate total nights and price
function calculateTotal($check_in, $check_out, $price) {
    $check_in_date = new DateTime($check_in);
    $check_out_date = new DateTime($check_out);
    $nights = $check_in_date->diff($check_out_date)->days;
    return $nights * $price;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations Management - Hotel Reservation System</title>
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
            <a href="reservations.php" class="active">Reservations</a>
        </nav>
        
        <main>
            <h2>Reservations Management</h2>
            
            <?php echo $message; ?>
            
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
                <a href="create_reservation.php" class="btn btn-primary">➕ Add New Reservation</a>
                
                <form method="GET" style="display: flex; gap: 10px; flex: 1; max-width: 400px;">
                    <input type="text" name="search" placeholder="Search reservations..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if ($search): ?>
                        <a href="reservations.php" class="btn btn-secondary">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <?php if ($reservations->num_rows > 0): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $reservations->fetch_assoc()): 
                                $total = calculateTotal($row['check_in_date'], $row['check_out_date'], $row['price_per_night']);
                            ?>
                                <tr>
                                    <td>#<?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['room_number'] . ' (' . $row['room_type'] . ')'); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['check_in_date'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['check_out_date'])); ?></td>
                                    <td>$<?php echo number_format($total, 2); ?></td>
                                    <td><span class="status status-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="edit_reservation.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this reservation?')">🗑️ Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No reservations found</h3>
                    <p>Create your first reservation to get started</p>
                    <a href="create_reservation.php" class="btn btn-primary" style="margin-top: 15px;">Add Reservation</a>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>


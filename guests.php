<?php
require_once 'config.php';

$message = '';

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM guests WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Guest deleted successfully!</div>';
    } else {
        $message = '<div class="alert alert-error">Error deleting guest!</div>';
    }
    $stmt->close();
}

// Get search query
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Get all guests with search
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM guests WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? ORDER BY created_at DESC");
    $search_param = "%$search%";
    $stmt->bind_param("sss", $search_param, $search_param, $search_param);
    $stmt->execute();
    $guests = $stmt->get_result();
} else {
    $guests = $conn->query("SELECT * FROM guests ORDER BY created_at DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guests Management - Hotel Reservation System</title>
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
            <a href="guests.php" class="active">Guests</a>
            <a href="rooms.php">Rooms</a>
            <a href="reservations.php">Reservations</a>
        </nav>
        
        <main>
            <h2>Guests Management</h2>
            
            <?php echo $message; ?>
            
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
                <a href="create_guest.php" class="btn btn-primary">➕ Add New Guest</a>
                
                <form method="GET" style="display: flex; gap: 10px; flex: 1; max-width: 400px;">
                    <input type="text" name="search" placeholder="Search guests..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if ($search): ?>
                        <a href="guests.php" class="btn btn-secondary">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <?php if ($guests->num_rows > 0): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $guests->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['first_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="edit_guest.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this guest?')">🗑️ Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No guests found</h3>
                    <p>Add your first guest to get started</p>
                    <a href="create_guest.php" class="btn btn-primary" style="margin-top: 15px;">Add Guest</a>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>


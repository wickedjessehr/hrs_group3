<?php
require_once 'config.php';

// Get statistics
$guests_count = $conn->query("SELECT COUNT(*) as count FROM guests")->fetch_assoc()['count'];
$rooms_count = $conn->query("SELECT COUNT(*) as count FROM rooms")->fetch_assoc()['count'];
$reservations_count = $conn->query("SELECT COUNT(*) as count FROM reservations")->fetch_assoc()['count'];
$available_rooms = $conn->query("SELECT COUNT(*) as count FROM rooms WHERE status = 'available'")->fetch_assoc()['count'];
$occupied_rooms = $conn->query("SELECT COUNT(*) as count FROM rooms WHERE status = 'occupied'")->fetch_assoc()['count'];
$pending_reservations = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE status = 'pending'")->fetch_assoc()['count'];

// Get recent reservations
$recent_reservations = $conn->query("
    SELECT r.id, r.check_in_date, r.check_out_date, r.status, 
           g.first_name, g.last_name, ro.room_number, ro.room_type
    FROM reservations r
    JOIN guests g ON r.guest_id = g.id
    JOIN rooms ro ON r.room_id = ro.id
    ORDER BY r.created_at DESC LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Reservation System - Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <div class="container">
        <header>
          <h1>Hotel Reservation System</h1>
        </header>
        
        <nav>
            <a href="index.php" class="active">Dashboard</a>
            <a href="guests.php">Guests</a>
            <a href="rooms.php">Rooms</a>
            <a href="reservations.php">Reservations</a>
        </nav>
        
        <main>
            <h2>Dashboard Overview</h2>
            
            <div class="stats-container">
                <div class="stat-card">
                    <h3>Total Guests</h3>
                    <div class="count"><?php echo $guests_count; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Rooms</h3>
                    <div class="count"><?php echo $rooms_count; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Available Rooms</h3>
                    <div class="count"><?php echo $available_rooms; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Occupied Rooms</h3>
                    <div class="count"><?php echo $occupied_rooms; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Reservations</h3>
                    <div class="count"><?php echo $reservations_count; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Pending Reservations</h3>
                    <div class="count"><?php echo $pending_reservations; ?></div>
                </div>
            </div>
            
            <h2>Recent Reservations</h2>
            
            <?php if ($recent_reservations->num_rows > 0): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $recent_reservations->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $row['id']; ?></td>
                                    <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                                    <td><?php echo $row['room_number'] . ' (' . $row['room_type'] . ')'; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['check_in_date'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['check_out_date'])); ?></td>
                                    <td><span class="status status-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No reservations yet</h3>
                    <p>Create your first reservation to get started</p>
                    <a href="create_reservation.php" class="btn btn-primary" style="margin-top: 15px;">Create Reservation</a>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>


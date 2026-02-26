<?php
require_once 'config.php';

$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    // Validation
    $errors = [];
    if (empty($first_name)) $errors[] = "First name is required";
    if (empty($last_name)) $errors[] = "Last name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (empty($phone)) $errors[] = "Phone is required";
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO guests (first_name, last_name, email, phone) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $first_name, $last_name, $email, $phone);
        
        if ($stmt->execute()) {
            header("Location: guests.php?success=1");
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
    <title>Add New Guest - Hotel Reservation System</title>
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
            <h2>Add New Guest</h2>
            
            <?php echo $message; ?>
            
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input type="text" id="first_name" name="first_name" required value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input type="text" id="last_name" name="last_name" required value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone *</label>
                        <input type="tel" id="phone" name="phone" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">✅ Create Guest</button>
                        <a href="guests.php" class="btn btn-danger">❌ Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>


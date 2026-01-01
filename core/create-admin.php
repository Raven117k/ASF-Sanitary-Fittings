<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
?>
<?php
include 'conn.php'; // Database connection

$success = $error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  // Validate input
  if (empty($username) || empty($password)) {
    $error = "Both fields are required.";
  } else {
    // Check if user already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
      $error = "Username already taken.";
    } else {
      $stmt->close();

      // Hash the password
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

      // Insert new admin user
      $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
      $stmt->bind_param("ss", $username, $hashedPassword);

      if ($stmt->execute()) {
        $success = "Admin user created successfully!";
      } else {
        $error = "Failed to create user.";
      }
    }

    $stmt->close();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin - ASF Admin</title>
    <link rel="shortcut icon" href="assets/images/logos/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="./assets/css/styles.min.css" />
    <style>
        .admin-form-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            padding: 20px;
        }
        
        .admin-form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            width: 100%;
            max-width: 500px;
        }
        
        .admin-form-card h2 {
            color: #333;
            margin-bottom: 1.5rem;
            text-align: center;
            font-weight: 600;
        }
        
        .form-label {
            font-weight: 500;
            color: #555;
        }
        
        .btn-primary {
            background: #4361ee;
            border: none;
            padding: 10px 20px;
            font-weight: 500;
            width: 100%;
        }
        
        .btn-primary:hover {
            background: #3a56d4;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <!-- Simple header for admin pages -->
    <nav class="navbar navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/images/logos/logo.png" alt="Vision Admin" height="40" class="me-2">
                <span class="fw-bold text-primary">ASF Admin</span>
            </a>
            <div class="d-flex align-items-center">
                <a href="index.php" class="btn btn-outline-primary btn-sm me-2">
                    <i class="fas fa-home me-1"></i> Dashboard
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="admin-form-container">
        <div class="admin-form-card">
            <h2>Create Admin User</h2>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required placeholder="Enter username">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Enter password">
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus me-2"></i>Create Admin User
                </button>
            </form>
            
            <div class="text-center mt-3">
                <a href="index.php" class="text-decoration-none">
                    <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <script src="./assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
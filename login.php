 <?php 
// Include the configuration file, which also starts the session
require_once 'includes/db_config.php';
// Redirect logged-in users to the dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<?php
// Include the configuration file, which also starts the session
require_once 'includes/db_config.php';

// Redirect logged-in users to the dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// --- LOGIN PROCESSING LOGIC ---
if (isset($_POST['login_submit'])) {
    $conn = connectDB();
    
    // 1. Sanitize user input
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password']; // Password is not escaped, but is hashed later
    
    // 2. Prepare the SQL statement to prevent SQL injection
    $sql = "SELECT user_id, password_hash, user_role FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // 3. Verify the password hash
        if (password_verify($password, $user['password_hash'])) {
            // Success! Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $username;
            $_SESSION['user_role'] = $user['user_role'];
            
            // Redirect to the main dashboard
            header('Location: dashboard.php');
            exit();
        } else {
            // Password verification failed
            $_SESSION['login_error'] = "Invalid username or password.";
        }
    } else {
        // Username not found
        $_SESSION['login_error'] = "Invalid username or password.";
    }

    $stmt->close();
    $conn->close();
    
    // Redirect back to login page to show error message
    header('Location: login.php');
    exit();
}
// The rest of the HTML/CSS for the login form follows below
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academy Login</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); width: 350px; }
        h2 { text-align: center; color: #007bff; margin-bottom: 25px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; transition: background-color 0.3s; }
        button:hover { background-color: #0056b3; }
        .error-message { color: red; text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>EEA Academy Login</h2>
        <?php 
        // Display any error messages set during login processing
        if (isset($_SESSION['login_error'])): ?>
            <p class="error-message"><?php echo $_SESSION['login_error']; unset($_SESSION['login_error']); ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login_submit">Log In</button>
        </form>
    </div>
</body>
</html>
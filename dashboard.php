 <?php
// Include the configuration file, which also starts the session
require_once 'includes/db_config.php';

// Check if user is logged in. If not, redirect them to the login page.
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academy Dashboard</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f7f6; padding: 20px; }
        .welcome { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #007bff; }
        .role { color: #28a745; font-weight: bold; }
        .logout a { color: #dc3545; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="welcome">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <p>Your role: <span class="role"><?php echo htmlspecialchars(ucfirst($_SESSION['user_role'])); ?></span></p>
        <p>This is your course dashboard. From here, you can see your enrolled courses, grades, and resources.</p>
        <p class="logout"><a href="logout.php">Log Out</a></p>
        
        </div>
</body>
</html>
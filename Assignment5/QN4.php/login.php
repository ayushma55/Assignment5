<?php 
session_start(); 
// Simulated user database 
$users = [ 
    'admin' => ['password' => 'admin123', 'role' => 'admin'], 
    'user' => ['password' => 'user123', 'role' => 'user'] 
]; 
// Handle login 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username'], 
$_POST['password'])) { 
    $username = $_POST['username']; 
    $password = $_POST['password']; 
    if (isset($users[$username]) && $users[$username]['password'] === $password) { 
        $_SESSION['username'] = $username; 
        $_SESSION['role'] = $users[$username]['role']; 
        header("Location: " . $_SERVER['PHP_SELF']); 
        exit(); 
    } else { 
        $error = "Invalid username or password."; 
    } 
} 
// Handle logout 
if (isset($_GET['logout'])) { 
    session_destroy(); 
    header("Location: " . $_SERVER['PHP_SELF']); 
    exit(); 
} 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Authentication and Authorization</title> 
    <style> 
        body { font-family: Arial, sans-serif; margin: 20px; } 
        .container { max-width: 400px; margin: auto; } 
        .error { color: red; } 
        .welcome { margin-bottom: 20px; } 
        button { padding: 10px 20px; font-size: 16px; } 
    </style> 
</head> 
<body> 
    <div class="container"> 
        <?php if (isset($_SESSION['username'])): ?> 
            <div class="welcome"> 
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2> 
                <p>Your role: <strong><?php echo htmlspecialchars($_SESSION['role']); 
?></strong></p> 
            </div> 
            <?php if ($_SESSION['role'] === 'admin'): ?> 
                <h3>Admin Dashboard</h3> 
                <p>This section is only accessible to admin users.</p> 
                <!-- Admin-specific content goes here --> 
            <?php else: ?> 
                <h3>User Dashboard</h3> 
                <p>This section is accessible to regular users.</p> 
                <!-- User-specific content goes here --> 
            <?php endif; ?> 
            <a href="?logout=true"><button>Logout</button></a> 
        <?php else: ?> 
            <h2>Login</h2> 
            <?php if (isset($error)): ?> 
                <p class="error"><?php echo htmlspecialchars($error); ?></p> 
            <?php endif; ?> 
            <form method="POST" action=""> 
                <label for="username">Username:</label><br> 
                <input type="text" id="username" name="username" required><br><br> 
                <label for="password">Password:</label><br> 
                <input type="password" id="password" name="password" required><br><br> 
                <button type="submit">Login</button> 
            </form> 
        <?php endif; ?> 
    </div> 
</body> 
</html>
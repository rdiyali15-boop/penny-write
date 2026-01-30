<?php
session_start();
// Ensure this path is correct for your setup
require_once __DIR__ . '/db.php';

$email = '';
$password = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email.';
    } elseif ($password === '') {
        $message = 'Please enter your password.';
    } else {
        // Prepare SQL to prevent injection
        $stmt = $pdo->prepare(
            'SELECT id, name, status, password_hash FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            $message = 'No VIP request found for this email.';
        } elseif (!password_verify($password, $user['password_hash'] ?? '')) {
            $message = 'Incorrect email or password.';
        } elseif ($user['status'] === 'blocked') {
            $message = 'Your account is blocked.';
        } elseif ($user['status'] === 'pending') {
            $message = 'Your VIP request is still pending.';
        } else {
            // Success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: vip_dashboard.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Meta tags to prevent caching -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <title>VIP Access | Penny Write</title>
    
    <!-- CSS with Versioning -->
    <link rel="stylesheet" href="css/vip_login.css?v=<?= time(); ?>">
    <link rel="icon" href="logo.jpg" type="image/jpg">
</head>
<body>

    <div class="login-container">
        <div class="login-card">
            <div class="logo-area">
                <!-- Ensure logo.jpg is in your root folder -->
                <img src="logo.jpg" alt="Penny Write VIP">
            </div>

            <h2>VIP Access</h2>
            <p class="subtitle">Enter the exclusive lounge</p>

            <?php if ($message): ?>
                <div class="error-msg">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        value="<?= htmlspecialchars($email) ?>" 
                        placeholder="vip@example.com"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        placeholder="••••••••"
                        required
                    >
                </div>

                <button type="submit" class="btn-login">
                    Enter Casino
                </button>
            </form>

            <div class="links">
                <a href="index.php">Back to Home</a>
                <a href="vip_request.php">Request Access</a>
            </div>
        </div>
    </div>

</body>
</html>
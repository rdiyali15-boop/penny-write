<?php
require_once __DIR__ . '/db.php';

$name = '';
$email = '';
$phone = '';
$facebook_name = '';
$password = '';
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $facebook_name = trim($_POST['facebook_name'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($name === '') {
        $errors[] = 'Name is required.';
    }

    // Email Validation
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required.';
    }

    // Phone Validation (New)
    // Strip non-numeric characters to check actual digit count
    $phoneDigits = preg_replace('/[^0-9]/', '', $phone);

    if ($phone === '') {
        $errors[] = 'Phone number is required.';
    } elseif (strlen($phoneDigits) < 10 || strlen($phoneDigits) > 15) {
        $errors[] = 'Please enter a valid phone number (10-15 digits).';
    }

    if ($password === '' || strlen($password) < 6) {
        $errors[] = 'Password is required (minimum 6 characters).';
    }

    if (empty($errors)) {
        // Check if Email ALREADY EXISTS
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $existingEmail = $stmt->fetch();

        // Check if Phone ALREADY EXISTS (Optional safety check)
        $stmt = $pdo->prepare('SELECT id FROM users WHERE phone = :phone LIMIT 1');
        $stmt->execute(['phone' => $phone]);
        $existingPhone = $stmt->fetch();

        if ($existingEmail) {
            $message = 'An account with this email already exists. <a href="vip_login.php" class="underline text-yellow-400 font-bold hover:text-white transition-colors">Login Here</a>';
        } elseif ($existingPhone) {
            $message = 'An account with this phone number already exists.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, phone, facebook_name, password_hash, status, created_at) VALUES (:name, :email, :phone, :facebook_name, :password_hash, :status, NOW())');
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'facebook_name' => $facebook_name,
                'password_hash' => $passwordHash,
                'status' => 'pending',
            ]);
            
            $message = 'Your VIP request has been submitted. We will review and approve eligible players. <a href="vip_login.php" class="underline text-yellow-400 font-bold hover:text-white transition-colors">Go to Login</a>';
            $name = $email = $phone = $facebook_name = $password = '';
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

    <title>VIP Access | Request</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Roboto+Condensed:wght@400;700&display=swap');

        body {
            background-color: #1a1a1a;
            background-image: 
                radial-gradient(circle at 50% 50%, #2a2a2a 0%, #111 100%),
                repeating-linear-gradient(45deg, rgba(0,0,0,0.1) 0px, rgba(0,0,0,0.1) 10px, transparent 10px, transparent 20px);
            font-family: 'Roboto Condensed', sans-serif;
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }

        .casino-text {
            font-family: 'Playfair Display', serif;
            background: linear-gradient(to bottom, #fff 0%, #ffd700 50%, #b8860b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.5));
        }

        .login-card {
            background: rgba(15, 15, 15, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 215, 0, 0.3);
            box-shadow: 0 0 40px rgba(0,0,0,0.8), inset 0 0 20px rgba(0,0,0,0.8);
        }

        .input-field {
            background: rgba(0, 0, 0, 0.6);
            border: 1px solid #333;
            transition: all 0.3s ease;
        }

        .input-field:focus {
            border-color: #ffd700;
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
            outline: none;
        }

        .btn-gold {
            background: linear-gradient(to bottom, #ff3333 0%, #990000 100%);
            border: 2px solid #ffd700;
            color: white;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
            position: relative;
            overflow: hidden;
            transition: transform 0.1s;
        }

        .btn-gold:hover {
            filter: brightness(1.1);
        }

        .btn-gold:active {
            transform: translateY(2px);
        }

        .btn-gold::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(45deg, transparent 40%, rgba(255,255,255,0.2) 50%, transparent 60%);
            transform: translateX(-100%);
            animation: sheen 3s infinite;
        }

        @keyframes sheen {
            0% { transform: translateX(-100%); }
            20% { transform: translateX(100%); }
            100% { transform: translateX(100%); }
        }
        
        .ornament {
            color: #ffd700;
            opacity: 0.5;
            font-size: 1.5rem;
            margin: 0 10px;
        }
    </style>
</head>
<body class="p-4 py-8">

    <!-- Background Decor -->
    <div class="fixed top-0 left-0 w-full h-full pointer-events-none z-0">
        <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-purple-900 rounded-full mix-blend-screen filter blur-[100px] opacity-20"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-yellow-900 rounded-full mix-blend-screen filter blur-[100px] opacity-20"></div>
    </div>

    <!-- Main Card -->
    <main class="w-full max-w-lg relative z-10">
        <div class="text-center mb-6">
            <h1 class="text-4xl md:text-5xl font-black casino-text tracking-wider uppercase mb-2">Join the Club</h1>
            <div class="flex items-center justify-center text-yellow-600/60 mb-2">
                <span class="ornament">♦</span>
                <span class="text-xs tracking-[0.3em] font-bold text-yellow-500 uppercase">VIP Access Request</span>
                <span class="ornament">♦</span>
            </div>
        </div>

        <div class="login-card rounded-2xl p-6 md:p-8 relative overflow-hidden">
            <!-- Top Gold Line -->
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-yellow-500 to-transparent opacity-50"></div>

            <?php if (!empty($message)): ?>
                <div class="mb-6 p-4 rounded bg-green-900/40 border border-green-500/50 text-green-200 text-sm text-center shadow-inner">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="mb-6 p-4 rounded bg-red-900/40 border border-red-500/50 text-red-200 text-sm shadow-inner">
                    <ul class="list-disc list-inside space-y-1">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" class="space-y-4">
                <div class="space-y-2">
                    <label class="block text-xs uppercase tracking-widest text-yellow-500/80 font-bold ml-1">Full Name</label>
                    <input type="text" name="name" 
                           class="input-field w-full px-4 py-3 rounded-lg text-gray-100 placeholder-gray-600"
                           placeholder="James Bond"
                           value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="block text-xs uppercase tracking-widest text-yellow-500/80 font-bold ml-1">Email</label>
                        <input type="email" name="email" 
                               class="input-field w-full px-4 py-3 rounded-lg text-gray-100 placeholder-gray-600"
                               placeholder="vip@example.com"
                               value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs uppercase tracking-widest text-yellow-500/80 font-bold ml-1">Phone</label>
                        <input type="text" name="phone" 
                               class="input-field w-full px-4 py-3 rounded-lg text-gray-100 placeholder-gray-600"
                               placeholder="+1 (555) 000-0000"
                               value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs uppercase tracking-widest text-yellow-500/80 font-bold ml-1">Create Password</label>
                    <input type="password" name="password" 
                           class="input-field w-full px-4 py-3 rounded-lg text-gray-100 placeholder-gray-600"
                           placeholder="Minimum 6 characters"
                           value="<?php echo htmlspecialchars($password, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs uppercase tracking-widest text-yellow-500/80 font-bold ml-1">Facebook Name <span class="text-gray-500 normal-case tracking-normal font-normal">(Optional)</span></label>
                    <input type="text" name="facebook_name" 
                           class="input-field w-full px-4 py-3 rounded-lg text-gray-100 placeholder-gray-600"
                           placeholder="For faster verification"
                           value="<?php echo htmlspecialchars($facebook_name, ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="pt-4">
                    <button type="submit" class="btn-gold w-full py-4 rounded-lg shadow-lg">
                        Submit Request
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center border-t border-white/10 pt-6">
                <p class="text-gray-400 text-sm">Already have VIP Access?</p>
                <a href="vip_login.php" class="inline-block mt-2 text-yellow-500 hover:text-white transition-colors border-b border-yellow-500/50 hover:border-white pb-0.5 text-sm font-bold uppercase tracking-wide">
                    Login Here
                </a>
            </div>
            
            <!-- Bottom Gold Line -->
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-yellow-500 to-transparent opacity-50"></div>
        </div>
        
        <div class="text-center mt-8 opacity-40 hover:opacity-100 transition-opacity">
            <a href="index.php" class="text-xs uppercase tracking-widest text-white">&larr; Return to Home</a>
        </div>
    </main>

</body>
</html>
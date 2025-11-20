<?php
include "service/database.php";
session_start();

// Redirect if already logged in
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}

$error_message = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM login_paw WHERE username='$username'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['login_time'] = time();
            header("Location: dashboard.php");
            exit;
        } else {
            $error_message = "Invalid password!";
        }
    } else {
        $error_message = "Account not found!";
    }
}
?>

<?php include "layout/header.html"; ?>

<div class="flex items-center justify-center min-h-screen px-4">
    <div class="glass-effect rounded-2xl p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="crypto-font text-3xl font-bold gradient-text">CRYPTO<span class="text-yellow-400">TRACK</span></h1>
            <p class="text-gray-400 mt-2">Sign in to your account</p>
        </div>
        
        <?php if (!empty($error_message)): ?>
            <div class="bg-red-900/50 border border-red-700 text-red-200 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span><?php echo $error_message; ?></span>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-medium mb-2" for="username">
                    <i class="fas fa-user mr-2"></i>Username
                </label>
                <input 
                    type="text" 
                    id="username"
                    name="username" 
                    placeholder="Enter your username" 
                    required
                    class="w-full bg-gray-800/50 border border-gray-700 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                >
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-medium mb-2" for="password">
                    <i class="fas fa-lock mr-2"></i>Password
                </label>
                <input 
                    type="password" 
                    id="password"
                    name="password" 
                    placeholder="Enter your password" 
                    required
                    class="w-full bg-gray-800/50 border border-gray-700 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                >
            </div>
            
            <button 
                type="submit" 
                name="login"
                class="w-full bg-gradient-to-r from-yellow-500 to-amber-500 hover:from-yellow-600 hover:to-amber-600 text-white font-bold py-3 px-4 rounded-lg transition duration-300 transform hover:scale-105"
            >
                <i class="fas fa-sign-in-alt mr-2"></i>Sign In
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-gray-400">
                Don't have an account? 
                <a href="register.php" class="text-yellow-400 hover:text-yellow-300 font-medium transition duration-300">
                    Register here
                </a>
            </p>
        </div>
        
        <div class="mt-8 pt-6 border-t border-gray-700 text-center">
            <a href="index.php" class="text-gray-400 hover:text-white transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i>Back to Home
            </a>
        </div>
    </div>
</div>

<?php include "layout/footer.html"; ?>
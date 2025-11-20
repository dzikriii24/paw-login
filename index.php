<?php include "layout/header.html"; ?>

<div class="flex flex-col items-center justify-center min-h-screen px-4">
    <div class="text-center mb-12">
        <h1 class="crypto-font text-5xl md:text-7xl font-bold mb-4 gradient-text">CRYPTO<span class="text-yellow-400">TRACK</span></h1>
        <p class="text-xl text-gray-300 max-w-2xl mx-auto">Track your favorite meme coins and cryptocurrencies in real-time. Join our community today!</p>
    </div>
    
    <div class="glass-effect rounded-2xl p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold text-center mb-8">Welcome to Crypto Dashboard</h2>
        
        <div class="space-y-4">
            <a href="login.php" class="block w-full bg-gradient-to-r from-yellow-500 to-amber-500 hover:from-yellow-600 hover:to-amber-600 text-white font-bold py-3 px-4 rounded-lg text-center transition duration-300 transform hover:scale-105">
                <i class="fas fa-sign-in-alt mr-2"></i>Login
            </a>
            
            <a href="register.php" class="block w-full bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 text-white font-bold py-3 px-4 rounded-lg text-center transition duration-300 transform hover:scale-105">
                <i class="fas fa-user-plus mr-2"></i>Register
            </a>
        </div>
        
        <div class="mt-8 text-center text-gray-400">
            <p>Start tracking your crypto portfolio today!</p>
        </div>
    </div>
    
    <div class="mt-12 grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl">
        <div class="glass-effect rounded-xl p-4 text-center">
            <i class="fas fa-chart-line text-yellow-400 text-2xl mb-2"></i>
            <p class="text-sm">Real-time Data</p>
        </div>
        <div class="glass-effect rounded-xl p-4 text-center">
            <i class="fas fa-coins text-yellow-400 text-2xl mb-2"></i>
            <p class="text-sm">Meme Coins</p>
        </div>
        <div class="glass-effect rounded-xl p-4 text-center">
            <i class="fas fa-shield-alt text-yellow-400 text-2xl mb-2"></i>
            <p class="text-sm">Secure</p>
        </div>
        <div class="glass-effect rounded-xl p-4 text-center">
            <i class="fas fa-mobile-alt text-yellow-400 text-2xl mb-2"></i>
            <p class="text-sm">Mobile Friendly</p>
        </div>
    </div>
</div>

<?php include "layout/footer.html"; ?>
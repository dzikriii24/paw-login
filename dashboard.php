<?php 
session_start();
include "service/database.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Calculate session duration
$login_time = $_SESSION['login_time'];
$current_time = time();
$session_duration = $current_time - $login_time;
$hours = floor($session_duration / 3600);
$minutes = floor(($session_duration % 3600) / 60);
$seconds = $session_duration % 60;
?>

<?php include "layout/header.html"; ?>

<!-- Navigation -->
<nav class="glass-effect rounded-2xl mx-4 mt-4 p-4">
    <div class="flex flex-col md:flex-row justify-between items-center">
        <div class="flex items-center mb-4 md:mb-0">
            <h1 class="crypto-font text-2xl font-bold gradient-text">CRYPTO<span class="text-yellow-400">TRACK</span></h1>
        </div>
        
        <div class="flex items-center space-x-4">
            <div class="hidden md:flex items-center space-x-2 text-sm text-gray-300">
                <i class="fas fa-user-circle"></i>
                <span>Welcome, <b class="text-yellow-400"><?php echo $_SESSION['username']; ?></b></span>
            </div>
            
            <div class="hidden md:flex items-center space-x-2 text-sm text-gray-300">
                <i class="fas fa-clock"></i>
                <span>Session: <?php echo "$hours h $minutes m $seconds s"; ?></span>
            </div>
            
            <a href="logout.php" class="bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white font-medium py-2 px-4 rounded-lg transition duration-300 transform hover:scale-105">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </a>
            
            <!-- Mobile menu button -->
            <button id="menu-btn" class="md:hidden text-gray-300 hover:text-white focus:outline-none">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
    </div>
    
    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden md:hidden mt-4 pt-4 border-t border-gray-700">
        <div class="flex flex-col space-y-3">
            <div class="flex items-center space-x-2 text-gray-300">
                <i class="fas fa-user-circle"></i>
                <span>Welcome, <b class="text-yellow-400"><?php echo $_SESSION['username']; ?></b></span>
            </div>
            
            <div class="flex items-center space-x-2 text-gray-300">
                <i class="fas fa-clock"></i>
                <span>Session: <?php echo "$hours h $minutes m $seconds s"; ?></span>
            </div>
        </div>
    </div>
</nav>

<!-- Dashboard Content -->
<div class="mx-4 my-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Welcome Card -->
            <div class="glass-effect rounded-2xl p-6 mb-6">
                <h2 class="text-2xl font-bold mb-2">Welcome to Your Crypto Dashboard</h2>
                <p class="text-gray-300 mb-4">Track your favorite meme coins and cryptocurrencies in real-time. Stay updated with the latest market trends.</p>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-gradient-to-br from-yellow-500/20 to-amber-500/20 border border-yellow-500/30 rounded-xl p-4 text-center">
                        <i class="fas fa-coins text-yellow-400 text-2xl mb-2"></i>
                        <p class="text-sm font-medium">Meme Coins</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-500/20 to-cyan-500/20 border border-blue-500/30 rounded-xl p-4 text-center">
                        <i class="fas fa-chart-line text-blue-400 text-2xl mb-2"></i>
                        <p class="text-sm font-medium">Real-time Data</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-500/20 to-emerald-500/20 border border-green-500/30 rounded-xl p-4 text-center">
                        <i class="fas fa-wallet text-green-400 text-2xl mb-2"></i>
                        <p class="text-sm font-medium">Portfolio</p>
                    </div>
                    <div class="bg-gradient-to-br from-purple-500/20 to-pink-500/20 border border-purple-500/30 rounded-xl p-4 text-center">
                        <i class="fas fa-bell text-purple-400 text-2xl mb-2"></i>
                        <p class="text-sm font-medium">Alerts</p>
                    </div>
                </div>
            </div>
            
            <!-- Crypto Data Section -->
            <div class="glass-effect rounded-2xl p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Top Meme Coins</h2>
                    <button id="refresh-btn" class="bg-gradient-to-r from-yellow-500 to-amber-500 hover:from-yellow-600 hover:to-amber-600 text-white font-medium py-2 px-4 rounded-lg transition duration-300">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                </div>
                
                <div id="crypto-data" class="space-y-4">
                    <!-- Crypto data will be loaded here via JavaScript -->
                    <div class="flex justify-center items-center py-8">
                        <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-yellow-500"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Portfolio Summary -->
            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-xl font-bold mb-4">Portfolio Summary</h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">Total Value</span>
                        <span class="font-bold text-green-400">$0.00</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">24h Change</span>
                        <span class="font-bold text-green-400">+0.00%</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">Assets</span>
                        <span class="font-bold">0</span>
                    </div>
                    
                    <button class="w-full bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white font-medium py-2 px-4 rounded-lg transition duration-300 mt-4">
                        <i class="fas fa-plus mr-2"></i>Add Asset
                    </button>
                </div>
            </div>
            
            <!-- Market News -->
            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-xl font-bold mb-4">Crypto News</h3>
                
                <div class="space-y-4">
                    <div class="border-l-4 border-yellow-500 pl-4">
                        <p class="font-medium">Bitcoin hits new all-time high</p>
                        <p class="text-sm text-gray-400 mt-1">2 hours ago</p>
                    </div>
                    
                    <div class="border-l-4 border-green-500 pl-4">
                        <p class="font-medium">Ethereum upgrade scheduled</p>
                        <p class="text-sm text-gray-400 mt-1">5 hours ago</p>
                    </div>
                    
                    <div class="border-l-4 border-purple-500 pl-4">
                        <p class="font-medium">New meme coin trending</p>
                        <p class="text-sm text-gray-400 mt-1">1 day ago</p>
                    </div>
                </div>
                
                <button class="w-full bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-medium py-2 px-4 rounded-lg transition duration-300 mt-4">
                    <i class="fas fa-newspaper mr-2"></i>View All News
                </button>
            </div>
            
            <!-- Quick Actions -->
            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-xl font-bold mb-4">Quick Actions</h3>
                
                <div class="grid grid-cols-2 gap-3">
                    <button class="bg-gradient-to-r from-yellow-500 to-amber-500 hover:from-yellow-600 hover:to-amber-600 text-white font-medium py-2 px-3 rounded-lg transition duration-300 text-sm">
                        <i class="fas fa-exchange-alt mr-1"></i>Trade
                    </button>
                    
                    <button class="bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white font-medium py-2 px-3 rounded-lg transition duration-300 text-sm">
                        <i class="fas fa-wallet mr-1"></i>Deposit
                    </button>
                    
                    <button class="bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white font-medium py-2 px-3 rounded-lg transition duration-300 text-sm">
                        <i class="fas fa-chart-pie mr-1"></i>Analytics
                    </button>
                    
                    <button class="bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-medium py-2 px-3 rounded-lg transition duration-300 text-sm">
                        <i class="fas fa-cog mr-1"></i>Settings
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Crypto Data -->
<script>
// Function to fetch crypto data
async function fetchCryptoData() {
    try {
        // In a real application, you would use a real API key from CoinAPI or similar service
        // For demonstration, we'll use mock data that simulates real API responses
        
        // Mock data for popular meme coins
        const mockCryptoData = [
            {
                id: "dogecoin",
                name: "Dogecoin",
                symbol: "DOGE",
                price: 0.15,
                change24h: 2.5,
                volume: 1250000000,
                marketCap: 21000000000
            },
            {
                id: "shiba-inu",
                name: "Shiba Inu",
                symbol: "SHIB",
                price: 0.000025,
                change24h: -1.2,
                volume: 450000000,
                marketCap: 14700000000
            },
            {
                id: "pepe",
                name: "Pepe",
                symbol: "PEPE",
                price: 0.0000012,
                change24h: 5.7,
                volume: 320000000,
                marketCap: 5000000000
            },
            {
                id: "floki",
                name: "Floki Inu",
                symbol: "FLOKI",
                price: 0.000035,
                change24h: 3.1,
                volume: 180000000,
                marketCap: 3350000000
            },
            {
                id: "bonk",
                name: "Bonk",
                symbol: "BONK",
                price: 0.000012,
                change24h: -2.8,
                volume: 95000000,
                marketCap: 780000000
            }
        ];
        
        // Simulate API delay
        await new Promise(resolve => setTimeout(resolve, 800));
        
        displayCryptoData(mockCryptoData);
        
    } catch (error) {
        console.error("Error fetching crypto data:", error);
        document.getElementById('crypto-data').innerHTML = `
            <div class="text-center py-8 text-red-400">
                <i class="fas fa-exclamation-triangle text-2xl mb-2"></i>
                <p>Failed to load crypto data. Please try again later.</p>
            </div>
        `;
    }
}

// Function to display crypto data
function displayCryptoData(data) {
    const container = document.getElementById('crypto-data');
    
    if (!data || data.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-400">
                <i class="fas fa-coins text-2xl mb-2"></i>
                <p>No crypto data available.</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = data.map(coin => {
        const changeClass = coin.change24h >= 0 ? 'text-green-400' : 'text-red-400';
        const changeIcon = coin.change24h >= 0 ? 'fa-arrow-up' : 'fa-arrow-down';
        
        return `
            <div class="coin-card glass-effect rounded-xl p-4">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-yellow-500 to-amber-500 flex items-center justify-center mr-3">
                            <span class="font-bold text-white text-sm">${coin.symbol.substring(0, 3)}</span>
                        </div>
                        <div>
                            <h4 class="font-bold">${coin.name}</h4>
                            <p class="text-gray-400 text-sm">${coin.symbol}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-lg">$${coin.price.toLocaleString(undefined, { minimumFractionDigits: coin.price < 0.01 ? 6 : 2, maximumFractionDigits: coin.price < 0.01 ? 6 : 2 })}</p>
                        <p class="${changeClass} text-sm">
                            <i class="fas ${changeIcon} mr-1"></i>
                            ${coin.change24h >= 0 ? '+' : ''}${coin.change24h.toFixed(2)}%
                        </p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <div>
                        <p class="text-gray-400">Market Cap</p>
                        <p class="font-medium">$${(coin.marketCap / 1000000000).toFixed(2)}B</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Volume (24h)</p>
                        <p class="font-medium">$${(coin.volume / 1000000).toFixed(2)}M</p>
                    </div>
                </div>
                
                <div class="mt-3 flex space-x-2">
                    <button class="flex-1 bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white font-medium py-2 px-3 rounded-lg transition duration-300 text-sm">
                        <i class="fas fa-shopping-cart mr-1"></i>Buy
                    </button>
                    <button class="flex-1 bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white font-medium py-2 px-3 rounded-lg transition duration-300 text-sm">
                        <i class="fas fa-chart-line mr-1"></i>Details
                    </button>
                </div>
            </div>
        `;
    }).join('');
}

// Event listener for refresh button
document.getElementById('refresh-btn').addEventListener('click', function() {
    this.innerHTML = '<i class="fas fa-sync-alt animate-spin mr-2"></i>Refreshing...';
    this.disabled = true;
    
    fetchCryptoData().then(() => {
        this.innerHTML = '<i class="fas fa-sync-alt mr-2"></i>Refresh';
        this.disabled = false;
    });
});

// Load crypto data when page loads
document.addEventListener('DOMContentLoaded', function() {
    fetchCryptoData();
});
</script>

<?php include "layout/footer.html"; ?>
<!-- Sidebar -->
<div class="bg-gray-800 text-white w-64 min-h-screen">
    <div class="p-4 border-b border-gray-700">
        <h1 class="text-xl font-bold">Prestige Law Admin</h1>
        <p class="text-sm text-gray-400">Welcome, <?= $_SESSION['admin_username'] ?></p>
    </div>
    <nav class="p-4">
        <ul class="space-y-2">
            <li>
                <a href="../dashboard.php" class="flex items-center space-x-2 text-white hover:text-gold p-2 rounded hover:bg-gray-700 transition duration-300">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="../sections/hero.php" class="flex items-center space-x-2 text-white hover:text-gold p-2 rounded hover:bg-gray-700 transition duration-300">
                    <i class="fas fa-home"></i>
                    <span>Hero Section</span>
                </a>
            </li>
            <li>
                <a href="../sections/about.php" class="flex items-center space-x-2 text-white hover:text-gold p-2 rounded hover:bg-gray-700 transition duration-300">
                    <i class="fas fa-info-circle"></i>
                    <span>About Section</span>
                </a>
            </li>
            <li>
                <a href="../sections/services.php" class="flex items-center space-x-2 text-white hover:text-gold p-2 rounded hover:bg-gray-700 transition duration-300">
                    <i class="fas fa-balance-scale"></i>
                    <span>Services</span>
                </a>
            </li>
            <li>
                <a href="../sections/portfolio.php" class="flex items-center space-x-2 text-white hover:text-gold p-2 rounded hover:bg-gray-700 transition duration-300">
                    <i class="fas fa-briefcase"></i>
                    <span>Portfolio</span>
                </a>
            </li>
            <li>
                <a href="../sections/team.php" class="flex items-center space-x-2 text-white hover:text-gold p-2 rounded hover:bg-gray-700 transition duration-300">
                    <i class="fas fa-users"></i>
                    <span>Team</span>
                </a>
            </li>
            <li>
                <a href="../sections/contact.php" class="flex items-center space-x-2 text-white hover:text-gold p-2 rounded hover:bg-gray-700 transition duration-300">
                    <i class="fas fa-envelope"></i>
                    <span>Contact Info</span>
                </a>
            </li>
            <li class="pt-4 mt-4 border-t border-gray-700">
                <a href="../logout.php" class="flex items-center space-x-2 text-white hover:text-red-400 p-2 rounded hover:bg-gray-700 transition duration-300">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </nav>
</div>
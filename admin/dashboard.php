<?php
require_once '../config/functions.php';

if (!isAdminLoggedIn()) {
    redirect('login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Prestige Law</title>
    <link href="../assets/css/tailwind.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <div class="bg-gray-800 text-white w-64 min-h-screen">
            <div class="p-4 border-b border-gray-700">
                <h1 class="text-xl font-bold">Prestige Law Admin</h1>
                <p class="text-sm text-gray-400">Welcome, <?= $_SESSION['admin_username'] ?></p>
            </div>
            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="dashboard.php" class="flex items-center space-x-2 text-gold font-medium p-2 rounded bg-gray-700">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="sections/hero.php" class="flex items-center space-x-2 text-white hover:text-gold p-2 rounded hover:bg-gray-700 transition duration-300">
                            <i class="fas fa-home"></i>
                            <span>Hero Section</span>
                        </a>
                    </li>
                    <li>
                        <a href="sections/about.php" class="flex items-center space-x-2 text-white hover:text-gold p-2 rounded hover:bg-gray-700 transition duration-300">
                            <i class="fas fa-info-circle"></i>
                            <span>About Section</span>
                        </a>
                    </li>
                    <li>
                        <a href="sections/services.php" class="flex items-center space-x-2 text-white hover:text-gold p-2 rounded hover:bg-gray-700 transition duration-300">
                            <i class="fas fa-balance-scale"></i>
                            <span>Services</span>
                        </a>
                    </li>
                    <li>
                        <a href="sections/portfolio.php" class="flex items-center space-x-2 text-white hover:text-gold p-2 rounded hover:bg-gray-700 transition duration-300">
                            <i class="fas fa-briefcase"></i>
                            <span>Portfolio</span>
                        </a>
                    </li>
                    <li>
                        <a href="sections/team.php" class="flex items-center space-x-2 text-white hover:text-gold p-2 rounded hover:bg-gray-700 transition duration-300">
                            <i class="fas fa-users"></i>
                            <span>Team</span>
                        </a>
                    </li>
                    <li>
                        <a href="sections/contact.php" class="flex items-center space-x-2 text-white hover:text-gold p-2 rounded hover:bg-gray-700 transition duration-300">
                            <i class="fas fa-envelope"></i>
                            <span>Contact Info</span>
                        </a>
                    </li>
                    <li class="pt-4 mt-4 border-t border-gray-700">
                        <a href="logout.php" class="flex items-center space-x-2 text-white hover:text-red-400 p-2 rounded hover:bg-gray-700 transition duration-300">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard</h1>
            
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-gray-500">Total Services</h3>
                            <p class="text-3xl font-bold text-gray-800">
                                <?php 
                                $stmt = $pdo->query("SELECT COUNT(*) FROM services");
                                echo $stmt->fetchColumn();
                                ?>
                            </p>
                        </div>
                        <div class="text-gold text-3xl">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-gray-500">Team Members</h3>
                            <p class="text-3xl font-bold text-gray-800">
                                <?php 
                                $stmt = $pdo->query("SELECT COUNT(*) FROM team");
                                echo $stmt->fetchColumn();
                                ?>
                            </p>
                        </div>
                        <div class="text-gold text-3xl">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-gray-500">Case Studies</h3>
                            <p class="text-3xl font-bold text-gray-800">
                                <?php 
                                $stmt = $pdo->query("SELECT COUNT(*) FROM portfolio");
                                echo $stmt->fetchColumn();
                                ?>
                            </p>
                        </div>
                        <div class="text-gold text-3xl">
                            <i class="fas fa-briefcase"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h2>
                <div class="grid md:grid-cols-4 gap-4">
                    <a href="sections/hero.php" class="bg-gray-100 hover:bg-gold hover:text-white p-4 rounded-lg text-center transition duration-300">
                        <i class="fas fa-home text-2xl mb-2"></i>
                        <p>Edit Hero</p>
                    </a>
                    <a href="sections/services.php" class="bg-gray-100 hover:bg-gold hover:text-white p-4 rounded-lg text-center transition duration-300">
                        <i class="fas fa-plus text-2xl mb-2"></i>
                        <p>Add Service</p>
                    </a>
                    <a href="sections/team.php" class="bg-gray-100 hover:bg-gold hover:text-white p-4 rounded-lg text-center transition duration-300">
                        <i class="fas fa-user-plus text-2xl mb-2"></i>
                        <p>Add Team Member</p>
                    </a>
                    <a href="sections/contact.php" class="bg-gray-100 hover:bg-gold hover:text-white p-4 rounded-lg text-center transition duration-300">
                        <i class="fas fa-edit text-2xl mb-2"></i>
                        <p>Update Contact</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
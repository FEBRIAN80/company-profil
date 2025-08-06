<?php
require_once '../../config/functions.php';

if (!isAdminLoggedIn()) {
    redirect('admin/login.php');
}

// Get service ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch service data
$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if (!$service) {
    redirect('services.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_service'])) {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $icon = sanitizeInput($_POST['icon']);
    
    $stmt = $pdo->prepare("UPDATE services SET title = ?, description = ?, icon = ? WHERE id = ?");
    if ($stmt->execute([$title, $description, $icon, $id])) {
    $success = "Service updated successfully!";
    
    // Ambil ulang data layanan dengan query baru
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $service = $stmt->fetch();
    } else {
        $error = "Error updating service.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service - Prestige Law</title>
    <link href="../../assets/css/tailwind.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <?php include '../includes/admin-header.php'; ?>
    
    <div class="flex">
        <?php include '../includes/admin-sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Service</h1>
            
            <?php if (isset($success)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?= $success ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?= $error ?>
            </div>
            <?php endif; ?>
            
            <form action="" method="POST" class="bg-white p-6 rounded-lg shadow-md">
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label for="title" class="block text-gray-700 mb-2">Service Title</label>
                        <input type="text" id="title" name="title" value="<?= htmlspecialchars($service['title']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                    </div>
                    <div>
                        <label for="icon" class="block text-gray-700 mb-2">Icon Class</label>
                        <input type="text" id="icon" name="icon" value="<?= htmlspecialchars($service['icon']) ?>" placeholder="fas fa-balance-scale" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                        <p class="text-sm text-gray-500 mt-1">Use Font Awesome icon classes</p>
                    </div>
                    <div>
                        <label for="description" class="block text-gray-700 mb-2">Description</label>
                        <textarea id="description" name="description" rows="1" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold"><?= htmlspecialchars($service['description']) ?></textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-between">
                    <button type="submit" name="update_service" class="bg-gold hover:bg-darkgold text-gray-900 font-bold py-2 px-6 rounded-md transition duration-300">
                        Update Service
                    </button>
                    <a href="services.php" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-6 rounded-md transition duration-300">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
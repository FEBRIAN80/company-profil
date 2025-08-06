<?php
require_once '../../config/functions.php';
require_once '../../config/database.php';

if (!isAdminLoggedIn()) {
    redirect('admin/login.php');
}

// Get all services
$services = getServices();

// Handle form submission for adding new service
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $icon = sanitizeInput($_POST['icon']); // pastikan ini ada!
    
    $stmt = $pdo->prepare("INSERT INTO services (title, description, icon) VALUES (?, ?, ?)");
   if ($stmt->execute([$title, $description, $icon])) {
    $success = "Service added successfully!";
    $services = getServices(); // Refresh list
} else {
    $error = "Error adding service: " . implode(" | ", $stmt->errorInfo());
}

}

// Handle service deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = "Service deleted successfully!";
        $services = getServices(); // Refresh list
    } else {
        $error = "Error deleting service.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services - Prestige Law</title>
    <link href="../../assets/css/tailwind.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <?php include '../includes/admin-header.php'; ?>
    
    <div class="flex">
        <?php include '../includes/admin-sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage Services</h1>
            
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
            
            <!-- Add New Service Form -->
            <div class="bg-white p-6 rounded-lg shadow-md mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Add New Service</h2>
                <form action="" method="POST">
                    <div class="grid md:grid-cols-3 gap-4">
                        <div>
                            <label for="title" class="block text-gray-700 mb-2">Service Title</label>
                            <input type="text" id="title" name="title" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                        </div>
                        <div>
                            <label for="icon" class="block text-gray-700 mb-2">Icon Class</label>
                            <input type="text" id="icon" name="icon" placeholder="fas fa-balance-scale" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                            <p class="text-sm text-gray-500 mt-1">Use Font Awesome icon classes</p>
                        </div>
                        <div>
                            <label for="description" class="block text-gray-700 mb-2">Description</label>
                            <textarea id="description" name="description" rows="1" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold"></textarea>
                        </div>
                    </div>
                    <button type="submit" name="add_service" class="bg-gold hover:bg-darkgold text-gray-900 font-bold py-2 px-6 rounded-md transition duration-300 mt-4">
                        Add Service
                    </button>
                </form>
            </div>
            
            <!-- Services List -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Current Services</h2>
                
                <?php if (empty($services)): ?>
                <p class="text-gray-600">No services added yet.</p>
                <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Icon</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($services as $service): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-gold text-xl">
                                    <i class="<?= htmlspecialchars($service['icon']) ?>"></i>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($service['title']) ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-500"><?= htmlspecialchars($service['description']) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="edit-service.php?id=<?= $service['id'] ?>" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                    <a href="?delete=<?= $service['id'] ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this service?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
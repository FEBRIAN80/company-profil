<?php
require_once '../../config/functions.php';

if (!isAdminLoggedIn()) {
    redirect('admin/login.php');
}

// Get all portfolio items
$portfolio = getPortfolioItems();

// Handle form submission for adding new portfolio item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_portfolio'])) {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $client_name = sanitizeInput($_POST['client_name']);
    $case_result = sanitizeInput($_POST['case_result']);
    
    // Handle image upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadImage($_FILES['image']);
        if ($upload['success']) {
            $image = $upload['filename'];
        } else {
            $error = $upload['message'];
        }
    }
    
    if (!isset($error)) {
        $stmt = $pdo->prepare("INSERT INTO portfolio (title, description, image, client_name, case_result) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $description, $image, $client_name, $case_result])) {
            $success = "Portfolio item added successfully!";
            $portfolio = getPortfolioItems(); // Refresh list
        } else {
            $error = "Error adding portfolio item.";
        }
    }
}

// Handle portfolio item deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // First get the image filename to delete it
    $stmt = $pdo->prepare("SELECT image FROM portfolio WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    
    if ($item && $stmt = $pdo->prepare("DELETE FROM portfolio WHERE id = ?")) {
        if ($stmt->execute([$id])) {
            // Delete the associated image if it exists
            if (!empty($item['image']) && file_exists("../../uploads/{$item['image']}")) {
                unlink("../../uploads/{$item['image']}");
            }
            $success = "Portfolio item deleted successfully!";
            $portfolio = getPortfolioItems(); // Refresh list
        } else {
            $error = "Error deleting portfolio item.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Portfolio - Prestige Law</title>
    <link href="../../assets/css/tailwind.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <?php include '../includes/admin-header.php'; ?>
    
    <div class="flex">
        <?php include '../includes/admin-sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage Portfolio/Cases</h1>
            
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
            
            <!-- Add New Portfolio Item Form -->
            <div class="bg-white p-6 rounded-lg shadow-md mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Add New Case</h2>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label for="title" class="block text-gray-700 mb-2">Case Title</label>
                            <input type="text" id="title" name="title" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                        </div>
                        <div>
                            <label for="client_name" class="block text-gray-700 mb-2">Client Name</label>
                            <input type="text" id="client_name" name="client_name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                        </div>
                    </div>
                    <div class="mt-4">
                        <label for="description" class="block text-gray-700 mb-2">Description</label>
                        <textarea id="description" name="description" rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold"></textarea>
                    </div>
                    <div class="grid md:grid-cols-2 gap-4 mt-4">
                        <div>
                            <label for="case_result" class="block text-gray-700 mb-2">Case Result</label>
                            <input type="text" id="case_result" name="case_result" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                        </div>
                        <div>
                            <label for="image" class="block text-gray-700 mb-2">Image</label>
                            <input type="file" id="image" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                        </div>
                    </div>
                    <button type="submit" name="add_portfolio" class="bg-gold hover:bg-darkgold text-gray-900 font-bold py-2 px-6 rounded-md transition duration-300 mt-4">
                        Add Case
                    </button>
                </form>
            </div>
            
            <!-- Portfolio Items List -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Current Cases</h2>
                
                <?php if (empty($portfolio)): ?>
                <p class="text-gray-600">No portfolio items added yet.</p>
                <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Result</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($portfolio as $item): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if (!empty($item['image'])): ?>
                                    <img src="/uploads/<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="h-12 w-12 rounded-full object-cover">
                                    <?php else: ?>
                                    <div class="h-12 w-12 rounded-full bg-gray-200 flex items-center justify-center">
                                        <i class="fas fa-briefcase text-gray-500"></i>
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($item['title']) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500"><?= htmlspecialchars($item['client_name']) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500"><?= htmlspecialchars($item['case_result']) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="edit-portfolio.php?id=<?= $item['id'] ?>" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                    <a href="?delete=<?= $item['id'] ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this portfolio item?')">Delete</a>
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
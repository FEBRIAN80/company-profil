<?php
require_once '../../config/functions.php';

if (!isAdminLoggedIn()) {
    redirect('admin/login.php');
}

// Get portfolio item ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch portfolio item data
$stmt = $pdo->prepare("SELECT * FROM portfolio WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    redirect('portfolio.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_portfolio'])) {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $client_name = sanitizeInput($_POST['client_name']);
    $case_result = sanitizeInput($_POST['case_result']);
    
    // Handle image upload
    $image = $item['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadImage($_FILES['image']);
        if ($upload['success']) {
            // Delete old image if it exists
            if (!empty($item['image']) && file_exists("../../uploads/{$item['image']}")) {
                unlink("../../uploads/{$item['image']}");
            }
            $image = $upload['filename'];
        } else {
            $error = $upload['message'];
        }
    }
    
    if (!isset($error)) {
        $stmt = $pdo->prepare("UPDATE portfolio SET title = ?, description = ?, image = ?, client_name = ?, case_result = ? WHERE id = ?");
        if ($stmt->execute([$title, $description, $image, $client_name, $case_result, $id])) {
            $success = "Portfolio item updated successfully!";
            // Refresh item data
            $stmt->execute([$id]);
            $item = $stmt->fetch();
        } else {
            $error = "Error updating portfolio item.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Portfolio Item - Prestige Law</title>
    <link href="../../assets/css/tailwind.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <?php include '../includes/admin-header.php'; ?>
    
    <div class="flex">
        <?php include '../includes/admin-sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Case</h1>
            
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
            
            <form action="" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md">
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label for="title" class="block text-gray-700 mb-2">Case Title</label>
                        <input type="text" id="title" name="title" value="<?= htmlspecialchars($item['title']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                    </div>
                    <div>
                        <label for="client_name" class="block text-gray-700 mb-2">Client Name</label>
                        <input type="text" id="client_name" name="client_name" value="<?= htmlspecialchars($item['client_name']) ?>" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                    </div>
                </div>
                <div class="mt-4">
                    <label for="description" class="block text-gray-700 mb-2">Description</label>
                    <textarea id="description" name="description" rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold"><?= htmlspecialchars($item['description']) ?></textarea>
                </div>
                <div class="grid md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="case_result" class="block text-gray-700 mb-2">Case Result</label>
                        <input type="text" id="case_result" name="case_result" value="<?= htmlspecialchars($item['case_result']) ?>" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                    </div>
                    <div>
                        <label for="image" class="block text-gray-700 mb-2">Image</label>
                        <?php if (!empty($item['image'])): ?>
                        <div class="mb-2">
                            <img src="/uploads/<?= $item['image'] ?>" alt="Current Image" class="h-24 w-auto rounded-md">
                            <p class="text-sm text-gray-500 mt-1">Current image</p>
                        </div>
                        <?php endif; ?>
                        <input type="file" id="image" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                    </div>
                </div>
                <div class="mt-6 flex justify-between">
                    <button type="submit" name="update_portfolio" class="bg-gold hover:bg-darkgold text-gray-900 font-bold py-2 px-6 rounded-md transition duration-300">
                        Update Case
                    </button>
                    <a href="portfolio.php" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-6 rounded-md transition duration-300">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<?php
require_once '../../config/functions.php';

if (!isAdminLoggedIn()) {
    redirect('admin/login.php');
}

// Get current about data
$about = getAboutSection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $content = sanitizeInput($_POST['content']);
    $mission = sanitizeInput($_POST['mission']);
    $vision = sanitizeInput($_POST['vision']);
    
    // Handle image upload
    $image = $about['image'] ?? null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadImage($_FILES['image']);
        if ($upload['success']) {
            $image = $upload['filename'];
            // Delete old image if it exists
            if (!empty($about['image']) && file_exists("../../uploads/{$about['image']}")) {
                unlink("../../uploads/{$about['image']}");
            }
        } else {
            $error = $upload['message'];
        }
    }
    
    // Update or insert about data
    if (empty($about)) {
        $stmt = $pdo->prepare("INSERT INTO about_section (title, content, image, mission, vision) VALUES (?, ?, ?, ?, ?)");
    } else {
        $stmt = $pdo->prepare("UPDATE about_section SET title = ?, content = ?, image = ?, mission = ?, vision = ? WHERE id = ?");
        $stmt->bindValue(6, $about['id']);
    }
    
    $stmt->bindValue(1, $title);
    $stmt->bindValue(2, $content);
    $stmt->bindValue(3, $image);
    $stmt->bindValue(4, $mission);
    $stmt->bindValue(5, $vision);
    
    if ($stmt->execute()) {
        $success = "About section updated successfully!";
        $about = getAboutSection(); // Refresh data
    } else {
        $error = "Error updating about section.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage About Section - Prestige Law</title>
    <link href="../../assets/css/tailwind.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <?php include '../includes/admin-header.php'; ?>
    
    <div class="flex">
        <?php include '../includes/admin-sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage About Section</h1>
            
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
                <div class="mb-4">
                    <label for="title" class="block text-gray-700 mb-2">Title</label>
                    <input type="text" id="title" name="title" value="<?= htmlspecialchars($about['title'] ?? 'About Our Firm') ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                </div>
                
                <div class="mb-4">
                    <label for="content" class="block text-gray-700 mb-2">Content</label>
                    <textarea id="content" name="content" rows="6" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold"><?= htmlspecialchars($about['content'] ?? '') ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label for="mission" class="block text-gray-700 mb-2">Mission Statement</label>
                    <textarea id="mission" name="mission" rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold"><?= htmlspecialchars($about['mission'] ?? '') ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label for="vision" class="block text-gray-700 mb-2">Vision Statement</label>
                    <textarea id="vision" name="vision" rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold"><?= htmlspecialchars($about['vision'] ?? '') ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label for="image" class="block text-gray-700 mb-2">About Image</label>
                    <?php if (!empty($about['image'])): ?>
                    <div class="mb-2">
                        <img src="/lawfirm/uploads/<?= $about['image'] ?>" alt="Current About Image" class="max-w-full h-48 object-cover rounded-md">
                        <p class="text-sm text-gray-500 mt-1">Current image</p>
                    </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                    <p class="text-sm text-gray-500 mt-1">Recommended size: 800x600 pixels</p>
                </div>
                
                <button type="submit" class="bg-gold hover:bg-darkgold text-gray-900 font-bold py-2 px-6 rounded-md transition duration-300">
                    Save Changes
                </button>
            </form>
        </div>
    </div>
</body>
</html>
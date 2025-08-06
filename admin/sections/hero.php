<?php
require_once '../../config/functions.php';

if (!isAdminLoggedIn()) {
    redirect('admin/login.php');
}

// Get current hero data
$hero = getHeroSection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $subtitle = sanitizeInput($_POST['subtitle']);
    $cta_text = sanitizeInput($_POST['cta_text']);
    
    // Handle image upload
    $background_image = $hero['background_image'] ?? null;
    if (isset($_FILES['background_image']) && $_FILES['background_image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadImage($_FILES['background_image']);
        if ($upload['success']) {
            $background_image = $upload['filename'];
            // Delete old image if it exists
            if (!empty($hero['background_image']) && file_exists("../../uploads/{$hero['background_image']}")) {
                unlink("../../uploads/{$hero['background_image']}");
            }
        } else {
            $error = $upload['message'];
        }
    }
    
    // Update or insert hero data
    if (empty($hero)) {
        $stmt = $pdo->prepare("INSERT INTO hero_section (title, subtitle, background_image, cta_text) VALUES (?, ?, ?, ?)");
    } else {
        $stmt = $pdo->prepare("UPDATE hero_section SET title = ?, subtitle = ?, background_image = ?, cta_text = ? WHERE id = ?");
        $stmt->bindValue(5, $hero['id']);
    }
    
    $stmt->bindValue(1, $title);
    $stmt->bindValue(2, $subtitle);
    $stmt->bindValue(3, $background_image);
    $stmt->bindValue(4, $cta_text);
    
    if ($stmt->execute()) {
        $success = "Hero section updated successfully!";
        $hero = getHeroSection(); // Refresh data
    } else {
        $error = "Error updating hero section.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hero Section - Prestige Law</title>
    <link href="../..//assets/css/tailwind.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <?php include '../includes/admin-header.php'; ?>
    
    <div class="flex">
        <?php include '../includes/admin-sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage Hero Section</h1>
            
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
                    <input type="text" id="title" name="title" value="<?= htmlspecialchars($hero['title'] ?? '') ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                </div>
                
                <div class="mb-4">
                    <label for="subtitle" class="block text-gray-700 mb-2">Subtitle</label>
                    <textarea id="subtitle" name="subtitle" rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold"><?= htmlspecialchars($hero['subtitle'] ?? '') ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label for="cta_text" class="block text-gray-700 mb-2">Button Text</label>
                    <input type="text" id="cta_text" name="cta_text" value="<?= htmlspecialchars($hero['cta_text'] ?? 'Contact Us') ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                </div>
                
                <div class="mb-4">
                    <label for="background_image" class="block text-gray-700 mb-2">Background Image</label>
                    <?php if (!empty($hero['background_image'])): ?>
                    <div class="mb-2">
                        <img src="/lawfirm/uploads/<?= $hero['background_image'] ?>" alt="Uploaded Image" class="max-w-full h-48 object-cover rounded-md">
                        <p class="text-sm text-gray-500 mt-1">Current image</p>
                    </div>
                    <?php endif; ?>
                    <input type="file" id="background_image" name="background_image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                    <p class="text-sm text-gray-500 mt-1">Recommended size: 1920x1080 pixels</p>
                </div>
                
                <button type="submit" class="bg-gold hover:bg-darkgold text-gray-900 font-bold py-2 px-6 rounded-md transition duration-300">
                    Save Changes
                </button>
            </form>
        </div>
    </div>
</body>
</html>
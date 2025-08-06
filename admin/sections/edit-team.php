<?php
require_once '../../config/functions.php';

if (!isAdminLoggedIn()) {
    redirect('../login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data anggota tim
$stmt = $pdo->prepare("SELECT * FROM team WHERE id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch();

if (!$member) {
    redirect('team.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_team'])) {
    $name = sanitizeInput($_POST['name']);
    $position = sanitizeInput($_POST['position']);
    $expertise = sanitizeInput($_POST['expertise']);
    $bio = sanitizeInput($_POST['bio']);

    // Default gunakan gambar lama
    $image = $member['image'];

    //  Upload image jika ada file baru
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
        if (in_array($_FILES['image']['type'], $allowedTypes)) {
            $upload = uploadImage($_FILES['image']);
            if ($upload['success']) {
                // Hapus gambar lama jika ada
                if (!empty($member['image']) && file_exists("../../uploads/{$member['image']}")) {
                    unlink("../../uploads/{$member['image']}");
                }
                $image = $upload['filename'];
            } else {
                $error = $upload['message'];
            }
        } else {
            $error = "Format gambar tidak valid. Gunakan JPG, JPEG, PNG, atau WEBP.";
        }
    }

    if (!isset($error)) {
        $stmt = $pdo->prepare("UPDATE team SET name = ?, position = ?, expertise = ?, bio = ?, image = ? WHERE id = ?");
        if ($stmt->execute([$name, $position, $expertise, $bio, $image, $id])) {
            $success = "Team member updated successfully!";
            // Ambil ulang data anggota tim setelah update
            $stmt = $pdo->prepare("SELECT * FROM team WHERE id = ?");
            $stmt->execute([$id]);
            $member = $stmt->fetch();
        } else {
            $error = "Error updating team member.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Team Member - Law Firm Admin</title>
    <link href="../../assets/css/tailwind.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <?php include '../includes/admin-header.php'; ?>
    
    <div class="flex">
        <?php include '../includes/admin-sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Team Member</h1>
            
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
                        <label for="name" class="block text-gray-700 mb-2">Full Name</label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($member['name']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="position" class="block text-gray-700 mb-2">Position</label>
                        <input type="text" id="position" name="position" value="<?= htmlspecialchars($member['position']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="mt-4">
                    <label for="expertise" class="block text-gray-700 mb-2">Areas of Expertise</label>
                    <input type="text" id="expertise" name="expertise" value="<?= htmlspecialchars($member['expertise']) ?>" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mt-4">
                    <label for="bio" class="block text-gray-700 mb-2">Bio</label>
                    <textarea id="bio" name="bio" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($member['bio']) ?></textarea>
                </div>

                <div class="mt-4">
                    <label for="image" class="block text-gray-700 mb-2">Profile Image</label>
                    <?php if (!empty($member['image'])): ?>
                    <div class="mb-2">
                        <img src="/lawfirm/uploads/<?= htmlspecialchars($member['image']) ?>" alt="Current Image" class="h-24 w-auto rounded-full border">
                        <p class="text-sm text-gray-500 mt-1">Current image</p>
                    </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mt-6 flex justify-between">
                    <button type="submit" name="update_team" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-md transition duration-300">
                        Update Team Member
                    </button>
                    <a href="team.php" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-6 rounded-md transition duration-300">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

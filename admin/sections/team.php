<?php
require_once '../../config/functions.php';

if (!isAdminLoggedIn()) {
    redirect('admin/login.php');
}

// Get all team members
$team = getTeamMembers();

// Handle form submission for adding new team member
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_team'])) {
    $name = sanitizeInput($_POST['name']);
    $position = sanitizeInput($_POST['position']);
    $expertise = sanitizeInput($_POST['expertise']);
    $bio = sanitizeInput($_POST['bio']);
    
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
        $stmt = $pdo->prepare("INSERT INTO team (name, position, expertise, bio, image) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $position, $expertise, $bio, $image])) {
            $success = "Team member added successfully!";
            $team = getTeamMembers(); // Refresh list
        } else {
            $error = "Error adding team member.";
        }
    }
}

// Handle team member deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // First get the image filename to delete it
    $stmt = $pdo->prepare("SELECT image FROM team WHERE id = ?");
    $stmt->execute([$id]);
    $member = $stmt->fetch();
    
    if ($member && $stmt = $pdo->prepare("DELETE FROM team WHERE id = ?")) {
        if ($stmt->execute([$id])) {
            // Delete the associated image if it exists
            if (!empty($member['image']) && file_exists("../../uploads/{$member['image']}")) {
                unlink("../../uploads/{$member['image']}");
            }
            $success = "Team member deleted successfully!";
            $team = getTeamMembers(); // Refresh list
        } else {
            $error = "Error deleting team member.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Team - Prestige Law</title>
    <link href="../../assets/css/tailwind.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <?php include '../includes/admin-header.php'; ?>
    
    <div class="flex">
        <?php include '../includes/admin-sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage Team</h1>
            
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
            
            <!-- Add New Team Member Form -->
            <div class="bg-white p-6 rounded-lg shadow-md mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Add New Team Member</h2>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-gray-700 mb-2">Full Name</label>
                            <input type="text" id="name" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                        </div>
                        <div>
                            <label for="position" class="block text-gray-700 mb-2">Position</label>
                            <input type="text" id="position" name="position" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                        </div>
                    </div>
                    <div class="mt-4">
                        <label for="expertise" class="block text-gray-700 mb-2">Areas of Expertise</label>
                        <input type="text" id="expertise" name="expertise" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                    </div>
                    <div class="mt-4">
                        <label for="bio" class="block text-gray-700 mb-2">Bio</label>
                        <textarea id="bio" name="bio" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold"></textarea>
                    </div>
                    <div class="mt-4">
                        <label for="image" class="block text-gray-700 mb-2">Profile Image</label>
                        <input type="file" id="image" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                    </div>
                    <button type="submit" name="add_team" class="bg-gold hover:bg-darkgold text-gray-900 font-bold py-2 px-6 rounded-md transition duration-300 mt-4">
                        Add Team Member
                    </button>
                </form>
            </div>
            
            <!-- Team Members List -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Current Team Members</h2>
                
                <?php if (empty($team)): ?>
                <p class="text-gray-600">No team members added yet.</p>
                <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Position</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expertise</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($team as $member): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if (!empty($member['image'])): ?>
                                     <img src="/lawfirm/uploads/<?=$member['image'] ?>" alt="<?= htmlspecialchars($member['name']) ?>" class="h-12 w-12 rounded-full object-cover">
                                    <?php else: ?>
                                    <div class="h-12 w-12 rounded-full bg-gray-200 flex items-center justify-center">
                                        <i class="fas fa-user text-gray-500"></i>
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($member['name']) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500"><?= htmlspecialchars($member['position']) ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-500"><?= htmlspecialchars($member['expertise']) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="edit-team.php?id=<?= $member['id'] ?>" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                    <a href="?delete=<?= $member['id'] ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this team member?')">Delete</a>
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
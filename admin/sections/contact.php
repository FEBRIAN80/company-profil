<?php
require_once '../../config/functions.php';

if (!isAdminLoggedIn()) {
    redirect('admin/login.php');
}

// Get current contact info
$contact = getContactInfo();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = sanitizeInput($_POST['address']);
    $phone = sanitizeInput($_POST['phone']);
    $email = sanitizeInput($_POST['email']);
    $map_embed = $_POST['map_embed']; // Don't sanitize as it contains HTML
    $facebook = sanitizeInput($_POST['facebook']);
    $twitter = sanitizeInput($_POST['twitter']);
    $linkedin = sanitizeInput($_POST['linkedin']);
    
    // Update or insert contact info
    if (empty($contact)) {
        $stmt = $pdo->prepare("INSERT INTO contact_info (address, phone, email, map_embed, facebook, twitter, linkedin) VALUES (?, ?, ?, ?, ?, ?, ?)");
    } else {
        $stmt = $pdo->prepare("UPDATE contact_info SET address = ?, phone = ?, email = ?, map_embed = ?, facebook = ?, twitter = ?, linkedin = ? WHERE id = ?");
        $stmt->bindValue(8, $contact['id']);
    }
    
    $stmt->bindValue(1, $address);
    $stmt->bindValue(2, $phone);
    $stmt->bindValue(3, $email);
    $stmt->bindValue(4, $map_embed);
    $stmt->bindValue(5, $facebook);
    $stmt->bindValue(6, $twitter);
    $stmt->bindValue(7, $linkedin);
    
    if ($stmt->execute()) {
        $success = "Contact information updated successfully!";
        $contact = getContactInfo(); // Refresh data
    } else {
        $error = "Error updating contact information.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Contact Information - Prestige Law</title>
    <link href="../../assets/css/tailwind.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <?php include '../includes/admin-header.php'; ?>
    
    <div class="flex">
        <?php include '../includes/admin-sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage Contact Information</h1>
            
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
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Contact Details</h3>
                        
                        <div class="mb-4">
                            <label for="address" class="block text-gray-700 mb-2">Address</label>
                            <textarea id="address" name="address" rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold"><?= htmlspecialchars($contact['address'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label for="phone" class="block text-gray-700 mb-2">Phone Number</label>
                            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($contact['phone'] ?? '') ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                        </div>
                        
                        <div class="mb-4">
                            <label for="email" class="block text-gray-700 mb-2">Email Address</label>
                            <input type="email" id="email" name="email" value="<?= htmlspecialchars($contact['email'] ?? '') ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Social Media & Map</h3>
                        
                        <div class="mb-4">
                            <label for="facebook" class="block text-gray-700 mb-2">Facebook URL</label>
                            <input type="url" id="facebook" name="facebook" value="<?= htmlspecialchars($contact['facebook'] ?? '') ?>" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                        </div>
                        
                        <div class="mb-4">
                            <label for="twitter" class="block text-gray-700 mb-2">Twitter URL</label>
                            <input type="url" id="twitter" name="twitter" value="<?= htmlspecialchars($contact['twitter'] ?? '') ?>" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                        </div>
                        
                        <div class="mb-4">
                            <label for="linkedin" class="block text-gray-700 mb-2">LinkedIn URL</label>
                            <input type="url" id="linkedin" name="linkedin" value="<?= htmlspecialchars($contact['linkedin'] ?? '') ?>" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                        </div>
                        
                        <div class="mb-4">
                            <label for="map_embed" class="block text-gray-700 mb-2">Map Embed Code</label>
                            <textarea id="map_embed" name="map_embed" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold"><?= $contact['map_embed'] ?? '' ?></textarea>
                            <p class="text-sm text-gray-500 mt-1">Paste the iframe code from Google Maps</p>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="bg-gold hover:bg-darkgold text-gray-900 font-bold py-2 px-6 rounded-md transition duration-300 mt-4">
                    Save Changes
                </button>
            </form>
        </div>
    </div>
</body>
</html>
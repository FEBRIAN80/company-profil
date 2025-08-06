<?php
require_once 'database.php';
session_start();

// Redirect function
function redirect($url) {
    header("Location: $url");
    exit();
}

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Secure input data
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Image upload function
function uploadImage($file) {
    // Path ke folder lawfirm/uploads
    $targetDir = __DIR__ . '/../uploads/'; 
    
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $fileName = uniqid() . '-' . basename($file['name']);
    $targetPath = $targetDir . $fileName;
    
    $imageFileType = strtolower(pathinfo($targetPath, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    
    $check = getimagesize($file['tmp_name']);
    if($check === false) {
        return ['success' => false, 'message' => 'File is not an image.'];
    }
    
    if ($file['size'] > 5000000) {
        return ['success' => false, 'message' => 'File is too large (max 5MB).'];
    }
    
    if (!in_array($imageFileType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Only JPG, JPEG, PNG & GIF files are allowed.'];
    }
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $fileName];
    } else {
        return ['success' => false, 'message' => 'Error uploading file.'];
    }
}


// Get hero section data
function getHeroSection() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM hero_section LIMIT 1");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get about section data
function getAboutSection() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM about_section LIMIT 1");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all services
function getServices() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM services ORDER BY id DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get all portfolio items
function getPortfolioItems() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM portfolio ORDER BY id DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get all team members
function getTeamMembers() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM team ORDER BY id DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get contact info
function getContactInfo() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM contact_info LIMIT 1");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Admin login function
function adminLogin($username, $password) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $admin['username'];
        return true;
    }
    
    return false;
}
?>
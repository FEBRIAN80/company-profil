<?php
require_once 'config/functions.php';
$contact = getContactInfo();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $message = sanitizeInput($_POST['message']);
    
    // In a real application, you would send an email here
    $success = true; // Simulate success for demo
    
    if ($success) {
        $notification = [
            'type' => 'success',
            'message' => 'Thank you for your message. We will contact you shortly.'
        ];
    } else {
        $notification = [
            'type' => 'error',
            'message' => 'There was an error sending your message. Please try again.'
        ];
    }
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<main class="py-16">
    <section class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-serif font-bold text-gray-900 mb-4">Contact Us</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Get in touch with our legal experts</p>
            <div class="w-24 h-1 bg-gold mx-auto mt-4"></div>
        </div>
        
        <?php if (isset($notification)): ?>
        <div class="max-w-2xl mx-auto mb-8 p-4 rounded-md <?= $notification['type'] === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
            <?= $notification['message'] ?>
        </div>
        <?php endif; ?>
        
        <div class="grid md:grid-cols-2 gap-12">
            <div>
                <h2 class="text-2xl font-serif font-bold mb-6">Send Us a Message</h2>
                <form action="contact.php" method="POST" class="space-y-6">
                    <div>
                        <label for="name" class="block text-gray-700 mb-2">Full Name</label>
                        <input type="text" id="name" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                    </div>
                    <div>
                        <label for="email" class="block text-gray-700 mb-2">Email Address</label>
                        <input type="email" id="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                    </div>
                    <div>
                        <label for="phone" class="block text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold">
                    </div>
                    <div>
                        <label for="message" class="block text-gray-700 mb-2">Your Message</label>
                        <textarea id="message" name="message" rows="5" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gold"></textarea>
                    </div>
                    <button type="submit" class="btn-gold">Send Message</button>
                </form>
            </div>
            <div>
                <h2 class="text-2xl font-serif font-bold mb-6">Contact Information</h2>
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <div class="flex items-start mb-6">
                        <div class="text-gold mr-4 mt-1">
                            <i class="fas fa-map-marker-alt text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-1">Address</h3>
                            <p class="text-gray-600"><?= htmlspecialchars($contact['address'] ?? '123 Legal Avenue, Suite 100<br>New York, NY 10001') ?></p>
                        </div>
                    </div>
                    <div class="flex items-start mb-6">
                        <div class="text-gold mr-4 mt-1">
                            <i class="fas fa-phone-alt text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-1">Phone</h3>
                            <p class="text-gray-600"><?= htmlspecialchars($contact['phone'] ?? '+1 (555) 123-4567') ?></p>
                        </div>
                    </div>
                    <div class="flex items-start mb-6">
                        <div class="text-gold mr-4 mt-1">
                            <i class="fas fa-envelope text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-1">Email</h3>
                            <p class="text-gray-600"><?= htmlspecialchars($contact['email'] ?? 'info@prestigelaw.com') ?></p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="text-gold mr-4 mt-1">
                            <i class="fas fa-clock text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-1">Working Hours</h3>
                            <p class="text-gray-600">Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: By appointment only<br>Sunday: Closed</p>
                        </div>
                    </div>
                </div>
                
                <?php if (!empty($contact['map_embed'])): ?>
                <div class="mt-8 rounded-lg overflow-hidden shadow-md">
                    <?= $contact['map_embed'] ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
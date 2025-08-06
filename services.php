<?php
require_once 'config/functions.php';
$services = getServices();
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<main class="py-16">
    <section class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-serif font-bold text-gray-900 mb-4">Our Legal Services</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Comprehensive legal solutions tailored to meet your specific needs</p>
            <div class="w-24 h-1 bg-gold mx-auto mt-4"></div>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach($services as $service): ?>
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition duration-300">
                <div class="text-gold text-4xl mb-4">
                    <i class="fas fa-balance-scale"></i>
                </div>
                <h3 class="text-xl font-bold mb-3"><?= htmlspecialchars($service['title']) ?></h3>
                <p class="text-gray-600 mb-4"><?= htmlspecialchars($service['description']) ?></p>
                <a href="contact.php" class="text-gold hover:text-darkgold font-semibold inline-flex items-center">
                    Get Consultation <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
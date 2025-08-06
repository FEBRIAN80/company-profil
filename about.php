<?php
require_once 'config/functions.php';
$about = getAboutSection();
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<main class="py-16">
    <section class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-serif font-bold text-gray-900 mb-4"><?= htmlspecialchars($about['title'] ?? 'About Our Firm') ?></h1>
            <div class="w-24 h-1 bg-gold mx-auto"></div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
            <div class="rounded-lg overflow-hidden shadow-xl">
                <?php if (!empty($about['image'])): ?>
                <img src="/lawfirm/uploads/<?= $about['image'] ?>" alt="Our Law Firm" class="w-full h-auto">
                <?php else: ?>
                <div class="bg-gray-200 h-96 w-full flex items-center justify-center">
                    <span class="text-gray-500">Firm Image</span>
                </div>
                <?php endif; ?>
            </div>
            <div>
                <p class="text-gray-600 mb-6 leading-relaxed"><?= nl2br(htmlspecialchars($about['content'] ?? 'Founded in 1995, Prestige Law Partners has established itself as a leading full-service law firm committed to providing exceptional legal services with integrity and excellence. Our team of experienced attorneys brings together diverse expertise to offer comprehensive solutions tailored to our clients\' unique needs.')) ?></p>
            </div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-12">
            <div class="bg-white p-8 rounded-lg shadow-md">
                <h3 class="text-2xl font-serif font-bold text-gold mb-4">Our Mission</h3>
                <p class="text-gray-600"><?= nl2br(htmlspecialchars($about['mission'] ?? 'To deliver exceptional legal services with integrity, professionalism, and a commitment to excellence. We strive to understand our clients\' needs and provide innovative solutions that achieve their objectives.')) ?></p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-md">
                <h3 class="text-2xl font-serif font-bold text-gold mb-4">Our Vision</h3>
                <p class="text-gray-600"><?= nl2br(htmlspecialchars($about['vision'] ?? 'To be recognized as the premier law firm known for our exceptional legal expertise, unwavering commitment to our clients, and positive impact on the communities we serve.')) ?></p>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
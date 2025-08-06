<?php
require_once 'config/functions.php';
$portfolio = getPortfolioItems();
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<main class="py-16">
    <section class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-serif font-bold text-gray-900 mb-4">Our Notable Cases</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Success stories that demonstrate our legal expertise</p>
            <div class="w-24 h-1 bg-gold mx-auto mt-4"></div>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach($portfolio as $item): ?>
            <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition duration-300">
                <?php if (!empty($item['image'])): ?>
                <img src="/lawfirm/uploads/<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="w-full h-48 object-cover">
                <?php else: ?>
                <div class="bg-gray-200 h-48 w-full flex items-center justify-center">
                    <i class="fas fa-gavel text-gray-500 text-4xl"></i>
                </div>
                <?php endif; ?>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2"><?= htmlspecialchars($item['title']) ?></h3>
                    <?php if (!empty($item['client_name'])): ?>
                    <p class="text-gray-500 mb-3">Client: <?= htmlspecialchars($item['client_name']) ?></p>
                    <?php endif; ?>
                    <p class="text-gray-600 mb-4"><?= htmlspecialchars($item['description']) ?></p>
                    <?php if (!empty($item['case_result'])): ?>
                    <div class="bg-gray-100 p-3 rounded">
                        <p class="text-gold font-semibold">Result: <?= htmlspecialchars($item['case_result']) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
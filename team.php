<?php
require_once 'config/functions.php';
$team = getTeamMembers();
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<main class="py-16">
    <section class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-serif font-bold text-gray-900 mb-4">Our Legal Team</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Experienced attorneys dedicated to your success</p>
            <div class="w-24 h-1 bg-gold mx-auto mt-4"></div>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach($team as $member): ?>
            <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-lg transition duration-300">
                <div class="w-40 h-40 mx-auto mb-6 rounded-full overflow-hidden border-4 border-gold">
                    <?php if (!empty($member['image'])): ?>
                     <img src="/lawfirm/uploads/<?= $member['image'] ?>" alt="<?= htmlspecialchars($member['name']) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                    <div class="bg-gray-200 w-full h-full flex items-center justify-center">
                        <i class="fas fa-user text-gray-500 text-4xl"></i>
                    </div>
                    <?php endif; ?>
                </div>
                <h3 class="text-2xl font-bold"><?= htmlspecialchars($member['name']) ?></h3>
                <p class="text-gold mb-4"><?= htmlspecialchars($member['position']) ?></p>
                <p class="text-gray-600 mb-4"><?= htmlspecialchars($member['expertise']) ?></p>
                <p class="text-gray-500 text-sm"><?= htmlspecialchars($member['bio']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
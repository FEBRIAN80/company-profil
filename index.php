<?php
require_once 'config/functions.php';
$hero = getHeroSection();
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<main>
    <!-- Hero Section -->
    <section class="relative bg-gray-900 text-white h-screen flex items-center">
        <?php if (!empty($hero['background_image'])): ?>
        <div class="absolute inset-0">
            <img src="/lawfirm/uploads/<?= $hero['background_image'] ?>" alt="Law Firm Office" class="w-full h-full object-cover opacity-40">
        </div>
        <?php endif; ?>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-6xl font-serif font-bold mb-4"><?= htmlspecialchars($hero['title'] ?? 'Prestige Law Partners') ?></h1>
                <p class="text-xl md:text-2xl mb-8"><?= htmlspecialchars($hero['subtitle'] ?? 'Excellence in Legal Representation') ?></p>
                <a href="contact.php" class="btn-gold">
                    <?= htmlspecialchars($hero['cta_text'] ?? 'Contact Us') ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Services Preview Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-serif font-bold text-center mb-12">Our Legal Services</h2>
            
            <div class="grid md:grid-cols-3 gap-8">
                <?php 
                $services = getServices();
                foreach(array_slice($services, 0, 3) as $service): 
                ?>
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition duration-300">
                    <div class="text-gold text-3xl mb-4">
    <i class="<?= htmlspecialchars($service['icon']) ?>"></i>
</div>
                    <h3 class="text-xl font-bold mb-3"><?= htmlspecialchars($service['title']) ?></h3>
                    <p class="text-gray-600"><?= htmlspecialchars($service['description']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-12">
                <a href="services.php" class="text-gold hover:text-darkgold font-semibold inline-flex items-center">
                    View All Services <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- About Preview Section -->
    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <?php $about = getAboutSection(); ?>
                    <h2 class="text-3xl font-serif font-bold mb-6"><?= htmlspecialchars($about['title'] ?? 'About Our Firm') ?></h2>
                    <p class="text-gray-600 mb-6"><?= htmlspecialchars(substr($about['content'] ?? 'Founded in 1995, Prestige Law Partners has established itself as a leading full-service law firm...', 0, 200)) ?>...</p>
                    <a href="about.php" class="btn-gold inline-block">Learn More</a>
                </div>
                <div class="rounded-lg overflow-hidden shadow-lg">
                    <?php if (!empty($about['image'])): ?>
                    <img src="/lawfirm/uploads/<?= $about['image'] ?>" alt="Our Law Firm" class="w-full h-auto">
                    <?php else: ?>
                    <div class="bg-gray-200 h-64 w-full flex items-center justify-center">
                        <span class="text-gray-500">Firm Image</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Preview Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-serif font-bold text-center mb-12">Meet Our Team</h2>
            
            <div class="grid md:grid-cols-3 gap-8">
                <?php 
                $team = getTeamMembers();
                foreach(array_slice($team, 0, 3) as $member): 
                ?>
                <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-lg transition duration-300">
                    <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden border-4 border-gold">
                        <?php if (!empty($member['image'])): ?>
                         <img src="/lawfirm/uploads/<?= $member['image'] ?>" alt="<?= htmlspecialchars($member['name']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                        <div class="bg-gray-200 w-full h-full flex items-center justify-center">
                            <i class="fas fa-user text-gray-500 text-4xl"></i>
                        </div>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-xl font-bold"><?= htmlspecialchars($member['name']) ?></h3>
                    <p class="text-gold mb-2"><?= htmlspecialchars($member['position']) ?></p>
                    <p class="text-gray-600 text-sm"><?= htmlspecialchars($member['expertise']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-12">
                <a href="team.php" class="text-gold hover:text-darkgold font-semibold inline-flex items-center">
                    View Full Team <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
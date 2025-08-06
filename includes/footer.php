<footer class="bg-gray-900 text-white py-12">
    <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-8">
            <div>
                <h3 class="text-xl font-serif font-bold text-gold mb-4">Prestige Law</h3>
                <p class="text-gray-400">Providing exceptional legal services with integrity and excellence since 1995.</p>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="index.php" class="text-gray-400 hover:text-gold transition duration-300">Home</a></li>
                    <li><a href="about.php" class="text-gray-400 hover:text-gold transition duration-300">About Us</a></li>
                    <li><a href="services.php" class="text-gray-400 hover:text-gold transition duration-300">Services</a></li>
                    <li><a href="team.php" class="text-gray-400 hover:text-gold transition duration-300">Our Team</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Services</h4>
                <ul class="space-y-2">
                    <?php 
                    $services = getServices();
                    foreach(array_slice($services, 0, 4) as $service): 
                    ?>
                    <li><a href="services.php" class="text-gray-400 hover:text-gold transition duration-300"><?= htmlspecialchars($service['title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Contact Us</h4>
                <?php $contact = getContactInfo(); ?>
                <address class="text-gray-400 not-italic">
                    <p class="mb-2"><?= htmlspecialchars($contact['address'] ?? '123 Legal Avenue, Suite 100') ?></p>
                    <p class="mb-2"><i class="fas fa-phone-alt mr-2"></i> <?= htmlspecialchars($contact['phone'] ?? '+1 (555) 123-4567') ?></p>
                    <p class="mb-2"><i class="fas fa-envelope mr-2"></i> <?= htmlspecialchars($contact['email'] ?? 'info@prestigelaw.com') ?></p>
                </address>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center">
            <p class="text-gray-500 text-sm">&copy; <?= date('Y') ?> Prestige Law Partners. All rights reserved.</p>
            <div class="flex space-x-4 mt-4 md:mt-0">
                <a href="<?= htmlspecialchars($contact['facebook'] ?? '#') ?>" class="text-gray-400 hover:text-gold transition duration-300"><i class="fab fa-facebook-f"></i></a>
                <a href="<?= htmlspecialchars($contact['twitter'] ?? '#') ?>" class="text-gray-400 hover:text-gold transition duration-300"><i class="fab fa-twitter"></i></a>
                <a href="<?= htmlspecialchars($contact['linkedin'] ?? '#') ?>" class="text-gray-400 hover:text-gold transition duration-300"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
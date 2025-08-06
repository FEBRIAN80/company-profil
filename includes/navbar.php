<nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            <div class="flex-shrink-0 flex items-center">
                <a href="index.php" class="text-2xl font-serif font-bold text-gold">Prestige Law</a>
            </div>
            <div class="hidden md:block">
                <div class="ml-10 flex items-center space-x-8">
                    <a href="index.php" class="text-gray-800 hover:text-gold px-3 py-2 text-sm font-medium transition duration-300">Home</a>
                    <a href="about.php" class="text-gray-800 hover:text-gold px-3 py-2 text-sm font-medium transition duration-300">About</a>
                    <a href="services.php" class="text-gray-800 hover:text-gold px-3 py-2 text-sm font-medium transition duration-300">Services</a>
                    <a href="portfolio.php" class="text-gray-800 hover:text-gold px-3 py-2 text-sm font-medium transition duration-300">Cases</a>
                    <a href="team.php" class="text-gray-800 hover:text-gold px-3 py-2 text-sm font-medium transition duration-300">Our Team</a>
                    <a href="contact.php" class="text-gray-800 hover:text-gold px-3 py-2 text-sm font-medium transition duration-300">Contact</a>
                    <?php if(isAdminLoggedIn()): ?>
                        <a href="admin/dashboard.php" class="text-white bg-gray-800 hover:bg-gray-700 px-4 py-2 rounded-md text-sm font-medium transition duration-300">
                            Admin Panel
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="md:hidden">
                <!-- Mobile menu button -->
                <button type="button" class="text-gray-800 hover:text-gold focus:outline-none" id="mobile-menu-button">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile menu -->
    <div class="md:hidden hidden bg-white shadow-md" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="index.php" class="block px-3 py-2 text-gray-800 hover:text-gold">Home</a>
            <a href="about.php" class="block px-3 py-2 text-gray-800 hover:text-gold">About</a>
            <a href="services.php" class="block px-3 py-2 text-gray-800 hover:text-gold">Services</a>
            <a href="portfolio.php" class="block px-3 py-2 text-gray-800 hover:text-gold">Cases</a>
            <a href="team.php" class="block px-3 py-2 text-gray-800 hover:text-gold">Our Team</a>
            <a href="contact.php" class="block px-3 py-2 text-gray-800 hover:text-gold">Contact</a>
            <?php if(isAdminLoggedIn()): ?>
                <a href="admin/dashboard.php" class="block px-3 py-2 text-white bg-gray-800 rounded-md">
                    Admin Panel
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
<header class="w-full bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4 flex items-center justify-between">
        <!-- Logo -->
        <a href="index.php" class="flex items-center">
            <div class="bg-blue-600 text-white p-1.5 rounded mr-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </div>
            <span class="font-bold text-xl">Homelixt</span>
        </a>
        
        <!-- Navigation - Centered - Removed account-related items -->
        <nav class="hidden md:flex space-x-8 absolute left-1/2 transform -translate-x-1/2">
            <a href="index.php" class="text-gray-600 hover:text-blue-500 font-medium">Home</a>
            <a href="about.php" class="text-gray-600 hover:text-blue-500 font-medium">About</a>
            <a href="property.php" class="text-gray-600 hover:text-blue-500 font-medium">Properties</a>
            <a href="contact.php" class="text-gray-600 hover:text-blue-500 font-medium">Contact</a>
        </nav>
        
        <!-- Right Side: Contact Button and Search - Removed Submit Property -->
        <div class="flex items-center space-x-4">
            <!-- Search Form - Functional -->
            <div class="relative hidden md:block">
                <form action="property.php" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search properties..." class="pl-10 pr-4 py-2 border rounded-full focus:outline-none focus:ring-2 focus:ring-blue-400 w-56">
                    <button type="submit" class="absolute left-3 top-2.5 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </form>
            </div>
            
            <!-- Contact Us Button -->
            <a href="contact.php" class="hidden md:block bg-blue-600 text-white px-4 py-2 rounded-full hover:bg-blue-700 transition">Contact Us</a>
            
            <!-- Mobile Search Toggle -->
            <button class="md:hidden text-gray-600 hover:text-blue-500" id="mobile-search-toggle">
                <i class="fas fa-search"></i>
            </button>
            
            <!-- Mobile Menu Toggle -->
            <button class="md:hidden text-gray-600 hover:text-blue-500" id="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
    
    <!-- Mobile Search Form -->
    <div class="md:hidden hidden px-4 py-3 bg-white border-t" id="mobile-search">
        <form action="property.php" method="GET" class="relative">
            <input type="text" name="search" placeholder="Search properties..." class="w-full pl-10 pr-4 py-2 border rounded-full focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button type="submit" class="absolute left-3 top-2.5 text-gray-400">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
    
    <!-- Mobile Menu - Removed account-related items -->
    <div class="md:hidden hidden bg-white shadow-lg" id="mobile-menu">
        <nav class="flex flex-col p-4 space-y-3">
            <a href="index.php" class="text-gray-600 hover:text-blue-500 font-medium">Home</a>
            <a href="about.php" class="text-gray-600 hover:text-blue-500 font-medium">About</a>
            <a href="property.php" class="text-gray-600 hover:text-blue-500 font-medium">Properties</a>
            <a href="contact.php" class="text-gray-600 hover:text-blue-500 font-medium">Contact</a>
            <div class="flex mt-2">
                <a href="contact.php" class="bg-blue-600 text-white px-4 py-2 rounded-full hover:bg-blue-700 transition text-center flex-1">Contact Us</a>
            </div>
        </nav>
    </div>
    
    <script>
        document.getElementById('mobile-menu-toggle').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
        
        document.getElementById('mobile-search-toggle').addEventListener('click', function() {
            document.getElementById('mobile-search').classList.toggle('hidden');
        });
    </script>
</header>
<?php
require("config.php");
if (!isset($_SESSION['auser'])) {
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>LM HOMES</title>
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <!-- Custom Tailwind configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A', // Blue
                        secondary: '#F3F4F6', // Light Gray
                        accent: '#3B82F6', // Lighter Blue
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 w-64 bg-white shadow-md transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out z-50" id="sidebar">
        <!-- Sidebar Header -->
        <div class="p-4 flex items-center justify-between border-b border-gray-200">
            <!-- Logo -->
            <a href="dashboard.php" class="flex items-center space-x-2">
                <img src="assets/img/logo.png" alt="LM HOMES Logo" class="h-8 w-auto">
                <span class="text-lg font-bold text-primary">LM HOMES</span>
            </a>
            <!-- Mobile Menu Toggle -->
            <button id="mobile_btn" class="md:hidden text-primary focus:outline-none">
                <i class="fa fa-bars text-xl"></i>
            </button>
        </div>
        <!-- Sidebar Menu -->
        <div class="overflow-y-auto h-[calc(100%-8rem)] pt-4">
            <ul class="space-y-2 px-4">
                <li>
                    <a href="dashboard.php" class="flex items-center space-x-2 p-2 rounded-md hover:bg-accent hover:text-white <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-accent text-white' : 'text-gray-700'; ?>">
                        <i class="fa fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="adminlist.php" class="flex items-center space-x-2 p-2 rounded-md hover:bg-accent hover:text-white <?php echo basename($_SERVER['PHP_SELF']) == 'adminlist.php' ? 'bg-accent text-white' : 'text-gray-700'; ?>">
                        <i class="fa fa-users"></i>
                        <span>Admin Management</span>
                    </a>
                </li>
                <li>
                    <button class="flex items-center justify-between w-full p-2 rounded-md hover:bg-accent hover:text-white <?php echo in_array(basename($_SERVER['PHP_SELF']), ['propertyadd.php', 'propertyview.php']) ? 'bg-accent text-white' : 'text-gray-700'; ?>" onclick="toggleSubmenu(this)">
                        <div class="flex items-center space-x-2">
                            <i class="fa fa-building"></i>
                            <span>Properties</span>
                        </div>
                        <i class="fa fa-chevron-down transition-transform duration-200"></i>
                    </button>
                    <ul class="pl-6 space-y-1 <?php echo in_array(basename($_SERVER['PHP_SELF']), ['propertyadd.php', 'propertyview.php']) ? '' : 'hidden'; ?>">
                        <li><a href="propertyadd.php" class="block p-2 text-gray-700 hover:bg-gray-100 rounded-md <?php echo basename($_SERVER['PHP_SELF']) == 'propertyadd.php' ? 'bg-gray-100' : ''; ?>">Add Property</a></li>
                        <li><a href="propertyview.php" class="block p-2 text-gray-700 hover:bg-gray-100 rounded-md <?php echo basename($_SERVER['PHP_SELF']) == 'propertyview.php' ? 'bg-gray-100' : ''; ?>">View Properties</a></li>
                    </ul>
                </li>
                <li>
                    <a href="inquiries.php" class="flex items-center space-x-2 p-2 rounded-md hover:bg-accent hover:text-white <?php echo basename($_SERVER['PHP_SELF']) == 'inquiries.php' ? 'bg-accent text-white' : 'text-gray-700'; ?>">
                        <i class="fa fa-phone"></i>
                        <span>Property Inquiries</span>
                    </a>
                </li>
                <li>
                    <a href="contactview.php" class="flex items-center space-x-2 p-2 rounded-md hover:bg-accent hover:text-white <?php echo basename($_SERVER['PHP_SELF']) == 'contactview.php' ? 'bg-accent text-white' : 'text-gray-700'; ?>">
					<i class="fa fa-question"></i>
                        <span>Contact Inquiries</span>
                    </a>
                </li>
                <li>
                    <a href="newsletter_subscribers.php" class="flex items-center space-x-2 p-2 rounded-md hover:bg-accent hover:text-white <?php echo basename($_SERVER['PHP_SELF']) == 'feedbackview.php' ? 'bg-accent text-white' : 'text-gray-700'; ?>">
                        <i class="fa fa-star"></i>
                        <span>Subscribers Emails</span>
                    </a>
                </li>
                <li>
                    <a href="aboutview.php" class="flex items-center space-x-2 p-2 rounded-md hover:bg-accent hover:text-white <?php echo basename($_SERVER['PHP_SELF']) == 'aboutview.php' ? 'bg-accent text-white' : 'text-gray-700'; ?>">
                        <i class="fa fa-info"></i>
                        <span>About Page</span>
                    </a>
                </li>
				<li>
                    <a href="homepage.php" class="flex items-center space-x-2 p-2 rounded-md hover:bg-accent hover:text-white <?php echo basename($_SERVER['PHP_SELF']) == 'aboutview.php' ? 'bg-accent text-white' : 'text-gray-700'; ?>">
                        <i class="fa fa-info"></i>
                        <span>Homepage Content</span>
                    </a>
                </li>
				<li>
                    <a href="testimonials.php" class="flex items-center space-x-2 p-2 rounded-md hover:bg-accent hover:text-white <?php echo basename($_SERVER['PHP_SELF']) == 'aboutview.php' ? 'bg-accent text-white' : 'text-gray-700'; ?>">
                        <i class="fa fa-info"></i>
                        <span>Testimonials</span>
                    </a>
                </li>
				<li>
                    <a href="useragent.php" class="flex items-center space-x-2 p-2 rounded-md hover:bg-accent hover:text-white <?php echo basename($_SERVER['PHP_SELF']) == 'aboutview.php' ? 'bg-accent text-white' : 'text-gray-700'; ?>">
                        <i class="fa fa-info"></i>
                        <span>Agents</span>
                    </a>
                </li>
				
				
                <li>
                    <a href="contactsettings.php" class="flex items-center space-x-2 p-2 rounded-md hover:bg-accent hover:text-white <?php echo basename($_SERVER['PHP_SELF']) == 'contactsettings.php' ? 'bg-accent text-white' : 'text-gray-700'; ?>">
                        <i class="fa fa-phone"></i>
                        <span>Contact Settings</span>
                    </a>
                </li>
               
            </ul>
        </div>
        <!-- Fixed Logout Button at Bottom -->
        <div class="fixed bottom-0 left-0 w-64 bg-white border-t border-gray-200 p-4">
            <a href="logout.php" class="flex items-center space-x-2 p-2 rounded-md bg-red-500 text-white hover:bg-red-600">
                <i class="fa fa-sign-out"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <script>
        // Toggle mobile sidebar
        document.getElementById('mobile_btn').addEventListener('click', () => {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        });

        // Toggle submenu
        function toggleSubmenu(button) {
            const submenu = button.nextElementSibling;
            const chevron = button.querySelector('.fa-chevron-down');
            submenu.classList.toggle('hidden');
            chevron.classList.toggle('rotate-180');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (event) => {
            const sidebar = document.getElementById('sidebar');
            const mobileBtn = document.getElementById('mobile_btn');
            if (!sidebar.contains(event.target) && !mobileBtn.contains(event.target) && !sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.add('-translate-x-full');
            }
        });
    </script>
</body>
</html>
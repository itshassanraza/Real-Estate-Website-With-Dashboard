<?php 
ini_set('session.cache_limiter','public');
session_cache_limiter(false);
session_start();
include("config.php");								
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Learn about Homex, your trusted real estate partner.">
    <meta name="keywords" content="real estate, about, homex">
    <meta name="author" content="Homex Team">
    <title>Homex - About Us</title>
    <link rel="shortcut icon" href="images/favicon.ico">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A',
                        secondary: '#3B82F6',
                        accent: '#10B981',
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- AOS Animation Library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="css/modern.css">
    <style>
            @tailwind base;
@tailwind components;
@tailwind utilities;

:root {
    --primary: #1E3A8A; /* Deep Blue */
    --secondary: #3B82F6; /* Bright Blue */
    --accent: #10B981; /* Emerald Green */
    --background: #F8FAFC; /* Light Gray */
    --card-bg: rgba(255, 255, 255, 0.9); /* Glassmorphism white */
}

body {
    font-family: 'Inter', sans-serif;
    background: var(--background);
    @apply text-gray-800;
}

.bg-pattern {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32' width='32' height='32' fill='none' stroke='rgba(30, 58, 138, 0.1)' stroke-width='1'%3E%3Cpath d='M0 4 L4 0 L8 4 L4 8 Z'/%3E%3Cpath d='M28 4 L32 0 L28 8 L24 4 Z'/%3E%3Cpath d='M4 28 L0 32 L4 24 L8 28 Z'/%3E%3Cpath d='M28 28 L32 24 L28 32 L24 28 Z'/%3E%3C/svg%3E");
    background-size: 32px 32px;
}

.glass-card {
    background: var(--card-bg);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    @apply rounded-xl shadow-lg;
}

.btn-primary {
    @apply bg-gradient-to-r from-primary to-secondary text-white font-semibold py-3 px-6 rounded-lg transition-all duration-300 hover:shadow-lg hover:scale-105 focus:outline-none focus:ring-2 focus:ring-secondary focus:ring-opacity-50 flex items-center gap-2;
}

.btn-secondary {
    @apply border border-gray-200 text-gray-800 bg-white font-semibold py-3 px-6 rounded-lg transition-all duration-300 hover:bg-gray-100 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 flex items-center gap-2;
}

.input-field {
    @apply w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary focus:border-transparent transition-all duration-200;
}

.section-heading {
    @apply text-3xl md:text-4xl font-bold text-gray-800 mb-6 relative;
}

.section-heading::after {
    content: '';
    @apply absolute bottom-0 left-0 w-16 h-1 bg-gradient-to-r from-primary to-secondary;
}

.icon-box {
    @apply transition-all duration-300 hover:-translate-y-2 hover:shadow-xl;
}

.icon-box .icon {
    @apply transition-all duration-300;
}

.icon-box:hover .icon {
    @apply scale-110;
}

.social-icon {
    @apply bg-white/20 hover:bg-white/30 p-3 rounded-full transition-all duration-300;
}

#scrollToTop {
    @apply fixed bottom-6 right-6 bg-primary text-white p-3 rounded-full transition-all duration-300 hover:bg-secondary shadow-lg z-50;
}

@media (max-width: 768px) {
    .section-heading {
        @apply text-2xl;
    }
    .input-field {
        @apply p-2;
    }
    .btn-primary, .btn-secondary {
        @apply py-2 px-4 text-sm;
    }
}
        </style>

</head>
<body class="bg-gray-50">
    <div id="page-wrapper">
        <!-- Header -->
        <?php include("include/header.php"); ?>

        <!-- Banner -->
        <div class="relative w-full bg-cover bg-center h-[300px] bg-pattern text-white">
            <div class="absolute inset-0 bg-gradient-to-r from-primary to-secondary opacity-90"></div>
            <div class="container mx-auto px-4 h-full flex items-center justify-between relative z-10">
                <div data-aos="fade-right">
                    <h1 class="text-3xl md:text-4xl font-bold mb-2">About Us</h1>
                    <p class="text-white/80 max-w-lg">Discover our story and commitment to excellence in real estate.</p>
                </div>
                <nav aria-label="breadcrumb" class="hidden md:block" data-aos="fade-left">
                    <ol class="flex space-x-2 text-sm">
                        <li><a href="index.php" class="hover:text-blue-400">Home</a></li>
                        <li class="text-gray-300">/</li>
                        <li class="text-gray-300">About Us</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- About Section -->
        <div class="py-16">
            <div class="container mx-auto px-4">
                <?php 
                $query = mysqli_query($con, "SELECT * FROM about");
                while ($row = mysqli_fetch_array($query)) {
                ?>
                <div class="mb-12">
                    <h2 class="section-heading" data-aos="fade-up"><?php echo htmlspecialchars($row['1']); ?></h2>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="glass-card p-8" data-aos="fade-right">
                        <div class="prose prose-lg text-gray-600">
                            <?php echo $row['2']; ?>
                        </div>
                    </div>
                    <div class="relative overflow-hidden rounded-xl" data-aos="fade-left">
                        <img src="admin/upload/<?php echo $row['3']; ?>" alt="About Homex" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>

        <!-- Footer -->
        <?php include("include/footer.php"); ?>

        <!-- Scroll to Top -->
        <a href="#" id="scrollToTop" class="scale-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
            </svg>
        </a>
    </div>

    <!-- JavaScript -->
    <script src="js/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        $(document).ready(function() {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
            $(window).scroll(function() {
                if ($(this).scrollTop() > 300) {
                    $('#scrollToTop').addClass('scale-100');
                } else {
                    $('#scrollToTop').removeClass('scale-100');
                }
            });
            $('#scrollToTop').click(function(e) {
                e.preventDefault();
                $('html, body').animate({scrollTop: 0}, 800);
            });
        });
    </script>
</body>
</html>
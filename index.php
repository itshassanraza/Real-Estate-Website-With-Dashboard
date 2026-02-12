<?php
ini_set('session.cache_limiter', 'public');
session_cache_limiter(false);
session_start();
include("config.php");

// Fetch homepage content
$homepage_data = [];
$query = mysqli_query($con, "SELECT * FROM homepage_content");
if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $homepage_data[$row['section_name']] = $row;
    }
}

// Fetch testimonials
$testimonials = [];
$query = mysqli_query($con, "SELECT * FROM testimonials WHERE status=1 ORDER BY id DESC LIMIT 6");
if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $testimonials[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homelixt - Find Your Dream Home</title>
    <link rel="shortcut icon" href="images/favicon.ico">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1750A8',
                        secondary: '#0F3460',
                        accent: '#3B82F6',
                        light: '#F3F4F6',
                        dark: '#1F2937'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    },
                    boxShadow: {
                        'card': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
                        'hover': '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)'
                    },
                    backgroundImage: {
                        'pattern': 'url("data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%231750a8\' fill-opacity=\'0.05\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E")'
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- AOS Animation Library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

    <!-- Slick Slider -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />

    <style>
        body {
            scroll-behavior: smooth;
        }

        .gradient-text {
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            background-image: linear-gradient(45deg, #1750A8, #3B82F6);
        }

        .hero-video {
            object-fit: cover;
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            z-index: -1;
        }

        .property-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--tw-shadow-hover);
        }

        .favorite-btn {
            transition: all 0.3s ease;
        }

        .favorite-btn:hover {
            transform: scale(1.1);
        }

        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: skeleton-loading 1.5s infinite;
        }

        @keyframes skeleton-loading {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        .slick-prev,
        .slick-next {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            z-index: 10;
        }

        .slick-prev:hover,
        .slick-next:hover {
            background: #1750A8;
            color: white;
        }

        .slick-prev:before,
        .slick-next:before {
            color: #1750A8;
        }

        .slick-prev:hover:before,
        .slick-next:hover:before {
            color: white;
        }

        .parallax {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .badge {
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            backdrop-filter: blur(5px);
        }

        /* Gradient Animation for Overlay */
        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .animate-gradient {
            background: linear-gradient(45deg, rgba(0, 0, 0, 0.7), rgba(59, 130, 246, 0.3), rgba(0, 0, 0, 0.5));
            background-size: 200% 200%;
            animation: gradient 15s ease infinite;
        }

        /* Sticky Search Bar */
        .sticky {
            transition: all 0.3s ease;
        }

        /* Pulse Animation for Decorative Elements */
        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 0.7;
            }

            50% {
                transform: scale(1.2);
                opacity: 0.3;
            }

            100% {
                transform: scale(1);
                opacity: 0.7;
            }
        }

        .animate-pulse {
            animation: pulse 8s ease-in-out infinite;
        }

        /* Hover Effect for Quick Links */
        .quick-link {
            transition: all 0.3s ease;
        }

        .quick-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Card Shadow and Glow */
        .shadow-card {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .shadow-glow {
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.5);
        }

        /* Badge Styling */
        .badge {
            display: inline-block;
            font-size: 0.75rem;
            line-height: 1.5;
        }

        /* Pulse Animation for Decorative Elements */
        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 0.7;
            }

            50% {
                transform: scale(1.2);
                opacity: 0.3;
            }

            100% {
                transform: scale(1);
                opacity: 0.7;
            }
        }

        .animate-pulse {
            animation: pulse 8s ease-in-out infinite;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .property-card img {
                height: 60vw;
            }

            .text-4xl {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body class="bg-white">
    <!-- Page Loader -->
    <div id="page-loader" class="fixed inset-0 bg-white flex items-center justify-center z-50">
        <div class="w-16 h-16 border-8 border-gray-200 rounded-full border-t-primary animate-spin"></div>
    </div>

    <div id="page-wrapper" class="opacity-0 transition-opacity duration-500">
        <!-- Header -->
        <?php include("include/header.php"); ?>

        <!-- Hero Section -->
        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-pattern">
            <?php
            $hero = $homepage_data['hero'] ?? null;
            $videoSource = isset($homepage_data['video']['button_link']) && !empty($homepage_data['video']['button_link']) ?
                "Uploads/videos/" . $homepage_data['video']['button_link'] : "";

            if (!empty($videoSource)): ?>
                <video autoplay muted loop playsinline class="hero-video">
                    <source src="<?php echo $videoSource; ?>" type="video/mp4">
                </video>
            <?php elseif (!empty($hero['image'])): ?>
                <img src="Uploads/homepage/<?php echo $hero['image']; ?>" alt="Hero Background" class="hero-video object-cover parallax">
            <?php else: ?>
                <img src="./images/banner/newsletter-bg.jpg" alt="Hero Background" class="hero-video object-cover parallax">
            <?php endif; ?>
            <!-- Gradient Overlay with Animation -->
            <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/50 to-black/30 animate-gradient"></div>

            <div class="container mx-auto px-4 relative z-10 text-center">
                <!-- Tagline -->
                

                <!-- Main Headline -->
                <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6 mt-6 leading-tight" data-aos="zoom-in" data-aos-delay="200">
                    <?php echo !empty($hero['title']) ? $hero['title'] : 'Discover Your <span class="gradient-text">Dream Home</span>'; ?>
                </h1>

                <!-- Description -->
                <p class="text-white/90 text-lg md:text-2xl max-w-3xl mx-auto mb-8" data-aos="fade-up" data-aos-delay="300">
                    <?php echo !empty($hero['description']) ? $hero['description'] : 'Explore thousands of properties tailored to your lifestyle with expert guidance and seamless search tools.'; ?>
                </p>

                <!-- Search Form -->
                <form action="property.php" method="get" class="bg-white/95 p-6 rounded-2xl shadow-xl max-w-4xl mx-auto backdrop-blur-md sticky top-20 z-20" data-aos="fade-up" data-aos-delay="400">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                            <input type="text" name="location" placeholder="City or Zip Code" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Property Type</label>
                            <select name="type" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary transition">
                                <option value="">All Types</option>
                                <option value="apartment">Apartment</option>
                                <option value="house">House</option>
                                <option value="villa">Villa</option>
                                <option value="office">Office</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price Range</label>
                            <select name="price" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary transition">
                                <option value="">Any Price</option>
                                <option value="0-500000">$0 - $500,000</option>
                                <option value="500000-1000000">$500,000 - $1M</option>
                                <option value="1000000-">$1M+</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-primary text-white py-3 rounded-lg hover:bg-secondary transition transform hover:scale-105 flex items-center justify-center gap-2">
                                <i class="fas fa-search"></i>
                                Search Now
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Quick Links -->
                <div class="flex justify-center gap-4 mt-8" data-aos="fade-up" data-aos-delay="500">
                    <a href="property.php?type=house" class="px-4 py-2 bg-white/20 text-white rounded-full hover:bg-white/30 transition">Houses</a>
                    <a href="property.php?type=apartment" class="px-4 py-2 bg-white/20 text-white rounded-full hover:bg-white/30 transition">Apartments</a>
                    <a href="property.php?type=villa" class="px-4 py-2 bg-white/20 text-white rounded-full hover:bg-white/30 transition">Villas</a>
                </div>

                <!-- Trust Badge -->
                <div class="mt-8 text-white flex justify-center items-center gap-2" data-aos="fade-up" data-aos-delay="600">
                    <i class="fas fa-shield-alt text-accent"></i>
                    <p class="text-sm font-medium">Trusted by <?php echo mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) FROM user"))[0]; ?>+ happy clients</p>
                </div>

                <!-- Stats Section (Moved Up for Better Hierarchy) -->
                <div class="flex justify-center gap-12 mt-12 mb-12 text-white" data-aos="fade-up" data-aos-delay="700">
                    <div class="flex flex-col items-center">
                        <p class="text-4xl font-bold"><?php echo mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) FROM property"))[0]; ?>+</p>
                        <p class="text-sm">Properties Listed</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <p class="text-4xl font-bold"><?php echo mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) FROM user"))[0]; ?>+</p>
                        <p class="text-sm">Happy Clients</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <p class="text-4xl font-bold">10+</p>
                        <p class="text-sm">Years of Excellence</p>
                    </div>
                </div>
            </div>

            <!-- Decorative Elements -->
            <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-white/10 to-transparent"></div>
            <div class="absolute top-10 left-10 w-20 h-20 bg-accent/10 rounded-full animate-pulse"></div>
            <div class="absolute bottom-20 right-10 w-16 h-16 bg-primary/10 rounded-full animate-pulse"></div>
        </section>

        <!-- Featured Properties Section -->
        <section class="py-16 md:py-24 bg-pattern relative overflow-hidden">
            <!-- Decorative Element -->
            <div class="absolute bottom-10 right-10 w-16 h-16 bg-accent/10 rounded-full animate-pulse"></div>

            <div class="container mx-auto px-4">
                <div class="text-center mb-12" data-aos="fade-up">
                    <span class="text-primary font-semibold uppercase tracking-wider">
                        <?php echo !empty($homepage_data['featured']['subtitle']) ? $homepage_data['featured']['subtitle'] : 'Our Listings'; ?>
                    </span>
                    <h2 class="text-3xl md:text-4xl font-extrabold mt-2 bg-clip-text text-transparent bg-gradient-to-r from-primary to-accent">
                        <?php echo !empty($homepage_data['featured']['title']) ? $homepage_data['featured']['title'] : 'Featured Properties'; ?>
                    </h2>
                    <p class="text-gray-600 mt-4 max-w-2xl mx-auto leading-relaxed text-lg">
                        <?php echo !empty($homepage_data['featured']['description']) ? $homepage_data['featured']['description'] : 'Discover our curated selection of premium properties, including new listings and top-rated homes.'; ?>
                    </p>
                </div>

                <div class="property-slider" data-aos="fade-up" data-aos-delay="100">
                    <?php
                    // Fetch featured properties using the new schema
                    $query = mysqli_query($con, "SELECT * FROM property WHERE is_featured = 1 ORDER BY created_at DESC LIMIT 6");
                    if ($query && mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_array($query)) {
                            $propertyId = $row['id'];
                            $title = $row['title'];
                            $location = $row['location'];
                            $price = $row['price'];
                            $bedrooms = $row['bedrooms'];
                            $bathrooms = $row['bathrooms'];
                            $area_sqft = $row['area_sqft'];
                            $listing_type = $row['listing_type'];
                            $property_type = $row['property_type'];
                            $featured_image = $row['featured_image'];
                            $is_new = strtotime($row['created_at']) > strtotime('-7 days');
                    ?>
                            <div class="px-4">
                                <div class="property-card bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                                    <div class="relative overflow-hidden">
                                        <a href="propertydetail.php?title=<?php echo urlencode($title); ?>&pid=<?php echo $propertyId; ?>">
                                            <img src="<?php echo $featured_image; ?>" alt="<?php echo $title; ?>" class="w-full h-72 object-cover transition-transform duration-500 hover:scale-110">
                                        </a>
                                        <div class="absolute top-4 left-4">
                                            <span class="badge bg-gradient-to-r from-primary to-accent text-white px-3 py-1 rounded-full text-sm font-semibold">
                                                <?php echo $listing_type; ?>
                                            </span>
                                        </div>
                                        <?php if ($is_new): ?>
                                            <div class="absolute top-4 right-4">
                                                <span class="badge bg-accent text-white px-3 py-1 rounded-full text-sm font-semibold">New</span>
                                            </div>
                                        <?php endif; ?>
                                        <div class="absolute bottom-4 left-4">
                                            <span class="badge bg-white/80 text-dark px-3 py-1 rounded-full text-sm font-medium">
                                                <?php echo $property_type; ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="p-6">
                                        <div class="flex justify-between items-start mb-3">
                                            <a href="propertydetail.php?title=<?php echo urlencode($title); ?>&pid=<?php echo $propertyId; ?>" class="hover:text-primary transition">
                                                <h3 class="text-xl font-bold text-dark"><?php echo $title; ?></h3>
                                            </a>
                                            <p class="text-lg font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-primary to-accent">
                                                $<?php echo number_format($price); ?>
                                            </p>
                                        </div>
                                        <p class="text-gray-500 text-sm mb-4">
                                            <i class="fas fa-map-marker-alt mr-1"></i>
                                            <?php echo $location; ?>
                                        </p>
                                        <div class="flex items-center gap-4 text-gray-600 text-sm mb-4">
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-bed text-primary"></i>
                                                <span><?php echo $bedrooms; ?> Beds</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-bath text-primary"></i>
                                                <span><?php echo $bathrooms; ?> Baths</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-ruler-combined text-primary"></i>
                                                <span><?php echo $area_sqft; ?> sqft</span>
                                            </div>
                                        </div>
                                        <div class="flex justify-end">
                                            <a href="propertydetail.php?title=<?php echo urlencode($title); ?>&pid=<?php echo $propertyId; ?>" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-secondary transition transform hover:scale-105 text-sm font-semibold">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo '<div class="col-span-3 text-center py-10">No featured properties found!</div>';
                    }
                    ?>
                </div>
                <div class="text-center mt-12" data-aos="fade-up" data-aos-delay="200">
                    <a href="property.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-primary to-accent text-white px-6 py-3 rounded-full hover:shadow-glow transition transform hover:scale-105">
                        <?php echo !empty($homepage_data['featured']['button_text']) ? $homepage_data['featured']['button_text'] : 'View All Properties'; ?>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>



        <!-- Why Choose Us Section -->
        <section class="py-16 md:py-24 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12" data-aos="fade-up">
                    <span class="text-primary font-semibold">
                        <?php echo !empty($homepage_data['why_choose_us']['subtitle']) ? $homepage_data['why_choose_us']['subtitle'] : 'WHY US'; ?>
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold mt-2">
                        <?php echo !empty($homepage_data['why_choose_us']['title']) ? $homepage_data['why_choose_us']['title'] : 'Why Choose Homelixt'; ?>
                    </h2>
                    <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                        <?php echo !empty($homepage_data['why_choose_us']['description']) ? $homepage_data['why_choose_us']['description'] : 'We provide unparalleled expertise and personalized service to make your real estate journey seamless.'; ?>
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php
                    $features = [];
                    $query = mysqli_query($con, "SELECT * FROM homepage_features WHERE section_name='why_choose_us' ORDER BY sort_order LIMIT 3");
                    if ($query) {
                        while ($row = mysqli_fetch_assoc($query)) {
                            $features[] = $row;
                        }
                    }

                    foreach ($features as $index => $feature):
                        $delay = ($index + 1) * 100;
                    ?>
                        <div class="bg-gray-50 p-6 rounded-xl shadow-card" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                            <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center mb-4">
                                <i class="<?php echo $feature['icon']; ?> text-primary text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2"><?php echo $feature['title']; ?></h3>
                            <p class="text-gray-600">
                                <?php echo $feature['description']; ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <!-- Recent Properties Section -->
        <section class="py-16 md:py-20 bg-white relative overflow-hidden">
            <!-- Decorative Element -->
            <div class="absolute top-10 left-10 w-16 h-16 bg-accent/10 rounded-full animate-pulse"></div>

            <div class="container mx-auto px-4">
                <div class="flex flex-col md:flex-row justify-between items-center mb-12">
                    <div data-aos="fade-right">
                        <span class="text-primary font-semibold uppercase tracking-wider">New Listings</span>
                        <h2 class="text-3xl md:text-4xl font-extrabold mt-2 bg-clip-text text-transparent bg-gradient-to-r from-primary to-accent">
                            Recent Properties
                        </h2>
                        <p class="text-gray-600 mt-3 max-w-lg leading-relaxed text-lg">
                            Explore our latest property listings that have just hit the market and could be your perfect match.
                        </p>
                    </div>

                    <div class="mt-6 md:mt-0" data-aos="fade-left">
                        <a href="property.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-primary to-accent text-white px-6 py-3 rounded-full hover:shadow-glow transition transform hover:scale-105">
                            View All Properties
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php
                    // Fetch recent properties using the new schema
                    $query = mysqli_query($con, "SELECT * FROM property ORDER BY created_at DESC LIMIT 6");
                    $delay = 100;
                    if ($query && mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_array($query)) {
                            $delay += 100;
                            $propertyId = $row['id'];
                            $title = $row['title'];
                            $location = $row['location'];
                            $price = $row['price'];
                            $bedrooms = $row['bedrooms'];
                            $bathrooms = $row['bathrooms'];
                            $area_sqft = $row['area_sqft'];
                            $listing_type = $row['listing_type'];
                            $property_type = $row['property_type'];
                            $featured_image = $row['featured_image'];
                            $is_new = strtotime($row['created_at']) > strtotime('-7 days');
                    ?>
                            <div class="property-card bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                                <div class="relative overflow-hidden">
                                    <a href="propertydetail.php?title=<?php echo urlencode($title); ?>&pid=<?php echo $propertyId; ?>">
                                        <img src="<?php echo $featured_image; ?>" alt="<?php echo $title; ?>" class="w-full h-72 object-cover transition-transform duration-500 hover:scale-110">
                                    </a>
                                    <?php if ($listing_type): ?>
                                        <div class="absolute top-4 left-4">
                                            <span class="badge bg-gradient-to-r from-primary to-accent text-white px-3 py-1 rounded-full text-sm font-semibold">
                                                <?php echo $listing_type; ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($is_new): ?>
                                        <div class="absolute top-4 right-4">
                                            <span class="badge bg-accent text-white px-3 py-1 rounded-full text-sm font-semibold">New</span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="absolute bottom-4 left-4">
                                        <span class="badge bg-white/80 text-dark px-3 py-1 rounded-full text-sm font-medium">
                                            <?php echo $property_type; ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="p-6">
                                    <div class="flex justify-between items-center mb-3">
                                        <a href="propertydetail.php?title=<?php echo urlencode($title); ?>&pid=<?php echo $propertyId; ?>" class="hover:text-primary transition">
                                            <h3 class="text-xl font-bold text-dark"><?php echo $title; ?></h3>
                                        </a>
                                        <p class="text-lg font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-primary to-accent">
                                            $<?php echo number_format($price); ?>
                                        </p>
                                    </div>
                                    <p class="text-gray-500 text-sm mb-4">
                                        <i class="fas fa-map-marker-alt mr-1"></i>
                                        <?php echo $location; ?>
                                    </p>
                                    <div class="flex items-center gap-4 text-gray-600 text-sm mb-4">
                                        <?php if ($bedrooms): ?>
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-bed text-primary"></i>
                                                <span><?php echo $bedrooms; ?> Beds</span>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($bathrooms): ?>
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-bath text-primary"></i>
                                                <span><?php echo $bathrooms; ?> Baths</span>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($area_sqft): ?>
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-ruler-combined text-primary"></i>
                                                <span><?php echo $area_sqft; ?> sqft</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex justify-end">
                                        <a href="propertydetail.php?title=<?php echo urlencode($title); ?>&pid=<?php echo $propertyId; ?>" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-secondary transition transform hover:scale-105 text-sm font-semibold">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo '<div class="col-span-3 text-center py-10">No recent properties found!</div>';
                    }
                    ?>
                </div>

                <div class="text-center mt-12" data-aos="fade-up" data-aos-delay="200">
                    <a href="property.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-primary to-accent text-white px-6 py-3 rounded-full hover:shadow-glow transition transform hover:scale-105">
                        View All Properties
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Milestone Section -->
        <section class="py-16 md:py-24 bg-gray-50 relative overflow-hidden">
            <div class="container mx-auto px-4">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <!-- Left side: Image grid -->
                    <div data-aos="fade-right" data-aos-delay="100">
                        <div class="grid grid-cols-3 gap-4">
                            <!-- First Image (Full Height) -->
                            <?php
                            $milestoneImages = [];
                            $query = mysqli_query($con, "SELECT * FROM milestone_images ORDER BY sort_order LIMIT 3");
                            if ($query) {
                                while ($row = mysqli_fetch_assoc($query)) {
                                    $milestoneImages[] = $row;
                                }
                            }

                            if (!empty($milestoneImages[0]['image'])): ?>
                                <div class="col-span-2">
                                    <img src="Uploads/milestone/<?php echo $milestoneImages[0]['image']; ?>"
                                        alt="<?php echo $milestoneImages[0]['title']; ?>"
                                        class="w-full h-96 object-cover rounded-2xl shadow-md hover:scale-105 transition-transform duration-300">
                                </div>
                            <?php else: ?>
                                <div class="col-span-2">
                                    <img src="images/milestone-1.jpg" alt="Property exterior"
                                        class="w-full h-96 object-cover rounded-2xl shadow-md hover:scale-105 transition-transform duration-300">
                                </div>
                            <?php endif; ?>

                            <!-- Second and Third Images (Stacked Vertically) -->
                            <div class="flex flex-col gap-4">
                                <?php if (!empty($milestoneImages[1]['image'])): ?>
                                    <img src="Uploads/milestone/<?php echo $milestoneImages[1]['image']; ?>"
                                        alt="<?php echo $milestoneImages[1]['title']; ?>"
                                        class="w-full h-44 object-cover rounded-2xl shadow-md hover:scale-105 transition-transform duration-300">
                                <?php else: ?>
                                    <img src="images/milestone-2.jpg" alt="Property interior"
                                        class="w-full h-44 object-cover rounded-2xl shadow-md hover:scale-105 transition-transform duration-300">
                                <?php endif; ?>

                                <?php if (!empty($milestoneImages[2]['image'])): ?>
                                    <img src="Uploads/milestone/<?php echo $milestoneImages[2]['image']; ?>"
                                        alt="<?php echo $milestoneImages[2]['title']; ?>"
                                        class="w-full h-44 object-cover rounded-2xl shadow-md hover:scale-105 transition-transform duration-300">
                                <?php else: ?>
                                    <img src="images/milestone-3.jpg" alt="Property feature"
                                        class="w-full h-44 object-cover rounded-2xl shadow-md hover:scale-105 transition-transform duration-300">
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Right side: Content -->
                    <div data-aos="fade-left" data-aos-delay="200">
                        <h2 class="section-title text-3xl md:text-4xl font-extrabold text-dark mb-6 leading-tight">
                            <?php echo !empty($homepage_data['milestone']['title']) ? $homepage_data['milestone']['title'] : 'Celebrate Life\'s Moments<br>Your Extraordinary Journey'; ?>
                        </h2>
                        <div class="bg-white/50 p-6 rounded-xl shadow-sm mb-8 text-gray-700 leading-relaxed text-lg">
                            <?php
                            $description = !empty($homepage_data['milestone']['description'])
                                ? htmlspecialchars_decode($homepage_data['milestone']['description'])
                                : 'We\'ve helped <strong>thousands of clients</strong> find their perfect home and create <em>lasting memories</em> in spaces they love.';
                            echo $description;
                            ?>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-sm inline-block mb-8">
                            <div class="flex items-center">
                                <div class="text-4xl font-bold text-blue-600 mr-4">
                                    <?php echo !empty($homepage_data['milestone']['button_text']) ? (int)$homepage_data['milestone']['button_text'] : 10; ?>+
                                </div>
                                <div class="text-gray-800">years of experience<br>in the real estate industry</div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-4" data-aos="fade-up" data-aos-delay="400">
                            <a href="property.php" class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-secondary transition transform hover:scale-105 flex items-center">
                                View Properties
                            </a>
                            <a href="about.php" class="border-2 border-primary text-primary px-6 py-3 rounded-lg hover:bg-primary hover:text-white transition transform hover:scale-105 flex items-center">
                                <i class="fas fa-info-circle mr-2"></i>
                                Learn More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section class="py-16 md:py-24 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12" data-aos="fade-up">
                    <span class="text-primary font-semibold">
                        <?php echo !empty($homepage_data['how_it_works']['subtitle']) ? $homepage_data['how_it_works']['subtitle'] : 'OUR PROCESS'; ?>
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold mt-2">
                        <?php echo !empty($homepage_data['how_it_works']['title']) ? $homepage_data['how_it_works']['title'] : 'How It Works'; ?>
                    </h2>
                    <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                        <?php echo !empty($homepage_data['how_it_works']['description']) ? $homepage_data['how_it_works']['description'] : 'Follow these simple steps to find and secure your dream property with ease.'; ?>
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php
                    $steps = [];
                    $query = mysqli_query($con, "SELECT * FROM homepage_features WHERE section_name='how_it_works' ORDER BY sort_order LIMIT 3");
                    if ($query) {
                        while ($row = mysqli_fetch_assoc($query)) {
                            $steps[] = $row;
                        }
                    }

                    foreach ($steps as $index => $step):
                        $delay = ($index + 1) * 100;
                        $stepNumber = $index + 1;
                    ?>
                        <div class="relative" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                            <div class="bg-primary text-white w-10 h-10 rounded-full flex items-center justify-center font-bold absolute -top-5 left-0"><?php echo $stepNumber; ?></div>
                            <div class="bg-white p-6 rounded-xl shadow-card pt-12">
                                <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center mb-4">
                                    <i class="<?php echo $step['icon']; ?> text-primary"></i>
                                </div>
                                <h3 class="text-xl font-bold mb-2"><?php echo $step['title']; ?></h3>
                                <p class="text-gray-600">
                                    <?php echo $step['description']; ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
        </section>

        <!-- Featured Agents Section -->
        <section class="py-16 md:py-24 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12" data-aos="fade-up">
                    <span class="text-primary font-semibold">
                        <?php echo !empty($homepage_data['agents']['subtitle']) ? $homepage_data['agents']['subtitle'] : 'OUR TEAM'; ?>
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold mt-2">
                        <?php echo !empty($homepage_data['agents']['title']) ? $homepage_data['agents']['title'] : 'Meet Our Expert Agents'; ?>
                    </h2>
                    <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                        <?php echo !empty($homepage_data['agents']['description']) ? $homepage_data['agents']['description'] : 'Our dedicated team of real estate professionals is here to guide you every step of the way.'; ?>
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php
                    $query = mysqli_query($con, "SELECT * FROM user WHERE utype='agent' LIMIT 3");
                    if ($query && mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_array($query)) {
                            $uname = $row['uname'];
                            $uimage = $row['uimage'] ? "admin/user/{$row['uimage']}" : 'images/agents/default.jpg';
                            $email = $row['uemail'];
                    ?>
                            <div class="bg-white rounded-xl shadow-card p-6 text-center" data-aos="fade-up">
                                <img src="<?php echo $uimage; ?>" alt="<?php echo $uname; ?>" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                                <h3 class="text-xl font-bold"><?php echo $uname; ?></h3>
                                <p class="text-gray-600 mb-4">Real Estate Agent</p>
                                <a href="mailto:<?php echo $email; ?>" class="inline-flex items-center gap-2 text-primary hover:underline">
                                    <i class="fas fa-envelope"></i>
                                    Contact Agent
                                </a>
                            </div>
                        <?php
                        }
                    } else {
                        // Fallback agents
                        $fallbackAgents = [
                            ['name' => 'Jane Smith', 'email' => 'jane@homelixt.com'],
                            ['name' => 'John Doe', 'email' => 'john@homelixt.com'],
                            ['name' => 'Emily Brown', 'email' => 'emily@homelixt.com']
                        ];
                        foreach ($fallbackAgents as $agent) {
                        ?>
                            <div class="bg-white rounded-xl shadow-card p-6 text-center" data-aos="fade-up">
                                <div class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-user text-gray-400 text-2xl"></i>
                                </div>
                                <h3 class="text-xl font-bold"><?php echo $agent['name']; ?></h3>
                                <p class="text-gray-600 mb-4">Real Estate Agent</p>
                                <a href="mailto:<?php echo $agent['email']; ?>" class="inline-flex items-center gap-2 text-primary hover:underline">
                                    <i class="fas fa-envelope"></i>
                                    Contact Agent
                                </a>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="py-16 md:py-24 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12" data-aos="fade-up">
                    <span class="text-primary font-semibold">TESTIMONIALS</span>
                    <h2 class="text-3xl md:text-4xl font-bold mt-2">What Our Clients Say</h2>
                    <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                        Hear from our satisfied clients about their experiences with Homelixt.
                    </p>
                </div>
                <div class="testimonial-slider" data-aos="fade-up" data-aos-delay="100">
                    <?php
                    if (!empty($testimonials)) {
                        foreach ($testimonials as $testimonial) {
                    ?>
                            <div class="px-4">
                                <div class="bg-white rounded-xl p-6 shadow-card">
                                    <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($testimonial['message']); ?></p>
                                    <div class="flex items-center">
                                        <?php if (!empty($testimonial['image'])): ?>
                                            <img src="uploads/testimonials/<?php echo $testimonial['image']; ?>" alt="<?php echo $testimonial['name']; ?>" class="w-12 h-12 rounded-full object-cover">
                                        <?php else: ?>
                                            <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center">
                                                <i class="fas fa-user text-gray-400"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div class="ml-4">
                                            <h4 class="font-semibold"><?php echo $testimonial['name']; ?></h4>
                                            <p class="text-gray-500 text-sm"><?php echo $testimonial['position']; ?></p>
                                        </div>
                                        <div class="ml-auto text-yellow-400">
                                            <?php
                                            for ($i = 1; $i <= 5; $i++) {
                                                echo ($i <= $testimonial['rating']) ? "★" : "☆";
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                    } else {
                        // Fallback testimonial if none exist in database
                        ?>
                        <div class="px-4">
                            <div class="bg-white rounded-xl p-6 shadow-card">
                                <p class="text-gray-600 mb-4">
                                    Homelixt made finding my dream home a breeze. Their team was professional and attentive throughout the process.
                                </p>
                                <div class="flex items-center">
                                    <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="font-semibold">Sarah Johnson</h4>
                                        <p class="text-gray-500 text-sm">Home Buyer</p>
                                    </div>
                                    <div class="ml-auto text-yellow-400">★★★★★</div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>

        <!-- Call to Action Section -->
        <section class="py-16 md:py-24 bg-primary text-white relative">
            <!-- Background Image -->
            <div class="absolute inset-0 w-full h-full bg-cover bg-center parallax"
                style="background-image: url('<?php echo !empty($homepage_data['cta']['image']) ? "uploads/homepage/{$homepage_data['cta']['image']}" : 'images/banner/cta-bg.jpg'; ?>');">
            </div>

            <!-- Dark Overlay -->
            <div class="absolute inset-0 bg-black opacity-60"></div>

            <div class="container mx-auto px-4 relative z-10">
                <div class="text-center" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">
                        <?php echo !empty($homepage_data['cta']['title']) ? $homepage_data['cta']['title'] : 'Ready to Find Your Dream Home?'; ?>
                    </h2>
                    <p class="text-white/80 text-lg max-w-2xl mx-auto mb-8">
                        <?php echo !empty($homepage_data['cta']['description']) ? $homepage_data['cta']['description'] : 'Start your journey with Homelixt today. Browse properties or contact our team for personalized assistance.'; ?>
                    </p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="property.php" class="bg-white text-primary px-6 py-3 rounded-full hover:bg-gray-100 transition">
                            Browse Properties
                        </a>
                        <a href="contact.php" class="border-2 border-white text-white px-6 py-3 rounded-full hover:bg-white hover:text-primary transition">
                            Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Newsletter Section -->
        <section class="py-16 md:py-24 bg-white">
            <div class="container mx-auto px-4">
                <div class="bg-primary rounded-2xl overflow-hidden relative">
                    <div class="absolute inset-0 w-full h-full bg-cover bg-center opacity-20"
                        style="background-image: url('<?php echo !empty($homepage_data['newsletter']['image']) ? "uploads/homepage/{$homepage_data['newsletter']['image']}" : 'images/banner/newsletter-bg.jpg'; ?>')">
                    </div>

                    <div class="p-8 md:p-12 relative z-10">
                        <div class="max-w-xl" data-aos="fade-right">
                            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                                <?php echo !empty($homepage_data['newsletter']['title']) ? $homepage_data['newsletter']['title'] : 'Stay Updated With Real Estate Trends'; ?>
                            </h2>
                            <p class="text-white/80 mb-8">
                                <?php echo !empty($homepage_data['newsletter']['description']) ? $homepage_data['newsletter']['description'] : 'Subscribe to our newsletter for exclusive property listings, market insights, and expert advice delivered straight to your inbox.'; ?>
                            </p>

                            <!-- Newsletter subscription form -->
                            <form id="newsletterForm" action="subscribe.php" method="POST" class="flex flex-col sm:flex-row gap-3">
                                <input type="email" name="email" placeholder="Enter your email address" class="px-4 py-3 rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 w-full sm:w-2/3">
                                <button type="submit" class="bg-white text-primary font-medium px-6 py-3 rounded-lg hover:bg-gray-100 transition">
                                    Subscribe Now
                                </button>
                            </form>

                            <div id="newsletterResponse" class="hidden mt-4 p-3 rounded"></div>

                            <p class="text-white/60 text-sm mt-4">
                                By subscribing, you agree to our <a href="#" class="underline hover:text-white">Privacy Policy</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <?php include("include/footer.php"); ?>

        <!-- Scroll to Top -->
        <a href="#" id="scrollToTop" class="fixed bottom-6 right-6 bg-primary text-white p-3 rounded-full hover:bg-secondary transition shadow-lg scale-0">
            <i class="fas fa-chevron-up"></i>
        </a>
    </div>

    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script>
        // Page Loader
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('page-loader').classList.add('opacity-0');
                document.getElementById('page-wrapper').classList.remove('opacity-0');
                setTimeout(() => {
                    document.getElementById('page-loader').style.display = 'none';
                }, 500);
            }, 800);
        });

        // AOS Initialization
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Property Slider
        $('.property-slider').slick({
            dots: true,
            arrows: true,
            infinite: true,
            speed: 500,
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 5000,
            responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });

        // Testimonial Slider
        $('.testimonial-slider').slick({
            dots: true,
            arrows: false,
            infinite: true,
            speed: 500,
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 5000,
            responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });

        // Scroll to Top
        $(window).scroll(function() {
            if ($(this).scrollTop() > 300) {
                $('#scrollToTop').addClass('scale-100');
            } else {
                $('#scrollToTop').removeClass('scale-100');
            }
        });

        $('#scrollToTop').click(function(e) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: 0
            }, 800);
        });



        // Form Validation
        $('form').on('submit', function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                $(this).addClass('was-validated');
            } else {
                const $btn = $(this).find('button[type="submit"]');
                $btn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Loading...').prop('disabled', true);
            }
        });

        // Newsletter Form Submission
        $('#newsletterForm').on('submit', function(e) {
            e.preventDefault();

            const $form = $(this);
            const $submitBtn = $form.find('button[type="submit"]');
            const $response = $('#newsletterResponse');

            $submitBtn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: $form.serialize(),
                dataType: 'json',
                success: function(response) {
                    $response.removeClass('hidden bg-green-100 bg-red-100 bg-blue-100 text-green-700 text-red-700 text-blue-700');

                    if (response.status === 'success') {
                        $response.addClass('bg-green-100 text-green-700');
                        $form[0].reset();
                    } else if (response.status === 'error') {
                        $response.addClass('bg-red-100 text-red-700');
                    } else if (response.status === 'info') {
                        $response.addClass('bg-blue-100 text-blue-700');
                    }

                    $response.html('<p class="p-3 rounded">' + response.message + '</p>').fadeIn();
                },
                error: function() {
                    $response.removeClass('hidden').addClass('bg-red-100 text-red-700')
                        .html('<p class="p-3 rounded">An error occurred. Please try again.</p>').fadeIn();
                },
                complete: function() {
                    $submitBtn.html('Subscribe Now').prop('disabled', false);

                    // Hide message after 5 seconds
                    setTimeout(function() {
                        $response.fadeOut(function() {
                            $(this).addClass('hidden');
                        });
                    }, 5000);
                }
            });
        });
    </script>
</body>

</html>
<?php
ini_set('session.cache_limiter', 'public');
session_cache_limiter(false);
session_start();
include("config.php");

// Get property ID and title from URL
$pid = isset($_GET['pid']) ? mysqli_real_escape_string($con, $_GET['pid']) : '';
$title = isset($_GET['title']) ? mysqli_real_escape_string($con, $_GET['title']) : '';

// Validate property ID or title
if (empty($pid) && !empty($title)) {
    $query = mysqli_query($con, "SELECT id FROM property WHERE title='$title' LIMIT 1");
    if ($query && mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_array($query);
        $pid = $row['id'];
    }
}

// If no valid ID, redirect
if (empty($pid)) {
    header("Location: property.php");
    exit;
}

// Fetch property using new schema
$query = mysqli_query($con, "SELECT * FROM property WHERE id='$pid'");
if (!$query || mysqli_num_rows($query) == 0) {
    header("Location: property.php");
    exit;
}

$row = mysqli_fetch_array($query);
$propertyId = $row['id'];
$propertyTitle = $row['title'];
$propertyContent = $row['description'];
$location = $row['location'];
$price = $row['price'];
$type = $row['property_type'];
$bedrooms = $row['bedrooms'];
$bathrooms = $row['bathrooms'];
$area = $row['area_sqft'];
$listingType = $row['listing_type'];
$featuredImage = $row['featured_image'];
$gallery = !empty($row['gallery_images']) ? json_decode($row['gallery_images'], true) : [];
$features = !empty($row['features']) ? json_decode($row['features'], true) : [];
$additionalFeatures = $row['additional_features'] ?? '';
$status = $row['status'] ?? 'Available';
$meta_description = $row['meta_description'] ?? '';
$meta_keywords = $row['meta_keywords'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo $propertyTitle; ?> | Homelixt Real Estate</title>
    <link rel="shortcut icon" href="images/favicon.ico">
    <!-- SEO Meta Tags -->
    <?php if (!empty($meta_description)): ?>
        <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <?php endif; ?>
    <?php if (!empty($meta_keywords)): ?>
        <meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords); ?>">
    <?php endif; ?>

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
                        dark: '#1F2937'
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Swiper Slider -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <!-- Lightbox -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Swiper Slider Container */
        .swiper-container {
            z-index: 10;
            /* Low z-index for parent */
            margin-bottom: 2rem;
            /* Ensure space below banner */
        }

        /* Swiper Slider */
        .swiper {
            width: 100%;
            height: 500px;
            border-radius: 1rem;
            /* Removed overflow: hidden to prevent clipping */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            z-index: 10;
            /* Explicit low z-index */
            position: relative;
            /* Ensure proper stacking */
            transform: none;
            /* Neutralize transform stacking context */
        }

        .swiper-wrapper,
        .swiper-slide {
            z-index: 10 !important;
            /* Override Swiper’s internal z-index */
        }

        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .swiper-slide:hover img {
            transform: scale(1.1);
        }

        .gallery-thumbs {
            height: 100px;
            z-index: 10;
            overflow: hidden;
            /* Ensure thumbs don’t clip */
        }

        .gallery-thumbs .swiper-slide {
            opacity: 0.5;
            cursor: pointer;
            border-radius: 0.5rem;
            border: 2px solid transparent;
        }

        .gallery-thumbs .swiper-slide-thumb-active {
            opacity: 1;
            border-color: #3B82F6;
        }

        /* Card Animations */
        .property-card,
        .feature-badge {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .property-card:hover,
        .feature-badge:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        /* Glow Effect */
        .shadow-glow {
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.5);
        }

        /* Dropdown Menu */
        .dropdown {
            position: relative;
            z-index: 2000;
            /* High z-index */
            isolation: isolate;
            /* Independent stacking context */
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 0.5rem);
            /* Add offset to clear button */
            width: 250px;
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
            z-index: 2001;
            /* Higher than Swiper */
            padding: 0.5rem 0;
            transition: all 0.2s ease-in-out;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            will-change: z-index, opacity, transform;
            /* Prioritize stacking */
        }

        .dropdown-menu.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu#contactDropdown {
            left: 0;
            /* Align left */
        }

        .dropdown-menu#shareDropdown {
            right: 0;
            /* Align right */
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: #4b5563;
            transition: all 0.15s ease;
        }

        .dropdown-item:hover {
            background: #f3f4f6;
            color: #1750A8;
        }

        /* Social Share Buttons */
        .social-share-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .social-share-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Copy Tooltip */
        .copy-tooltip {
            position: absolute;
            background: #333;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            margin-bottom: 5px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.2s ease;
        }

        .copy-tooltip.active {
            opacity: 1;
            visibility: visible;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .swiper {
                height: 60vw;
            }

            .gallery-thumbs {
                height: 80px;
            }

            .text-4xl {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Header -->
    <?php include("include/header.php"); ?>

    <?php
    // Fetch contact information
    $contact_query = mysqli_query($con, "SELECT * FROM contact_settings WHERE id = 1");
    $contact_info = mysqli_fetch_assoc($contact_query) ?: [
        'phone' => '+1 012 345 6789',
        'whatsapp' => '+1 987 654 3210',
        'email' => 'contact@homelixt.com'
    ];
    ?>

    <!-- Property Details -->
    <div class="container mx-auto px-4 py-12">
        <!-- Breadcrumbs -->
        <nav class="flex mb-8" aria-label="Breadcrumb" data-aos="fade-down">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm">
                <li class="inline-flex items-center">
                    <a href="index.php" class="text-gray-500 hover:text-accent transition">
                        <i class="fas fa-home mr-2"></i> Home
                    </a>
                </li>
                <li class="inline-flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 mx-1"></i>
                    <a href="property.php" class="text-gray-500 hover:text-accent transition">Properties</a>
                </li>
                <li aria-current="page">
                    <i class="fas fa-chevron-right text-gray-400 mx-1"></i>
                    <span class="text-primary font-medium"><?php echo htmlspecialchars($propertyTitle); ?></span>
                </li>
            </ol>
        </nav>

        <!-- Property Title & Price Banner -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8 md:mb-16" data-aos="fade-up">
            <div class="flex flex-col md:flex-row justify-between md:items-center gap-4">
                <!-- Title and Location Section -->
                <div class="w-full md:w-auto">
                    <h1 class="text-2xl md:text-4xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-primary to-accent mb-2"><?php echo htmlspecialchars($propertyTitle); ?></h1>
                    <p class="text-gray-600 flex items-center text-base md:text-lg">
                        <i class="fas fa-map-marker-alt text-primary mr-2"></i> <?php echo htmlspecialchars($location); ?>
                    </p>
                </div>
                
                <!-- Price and Status Section -->
                <div class="flex flex-row md:flex-col items-center md:items-end justify-between w-full md:w-auto mt-4 md:mt-0">
                    <div class="text-xl md:text-3xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-primary to-accent">$<?php echo number_format($price); ?></div>
                    <div class="flex items-center gap-2">
                        <span class="badge bg-gradient-to-r from-primary to-accent text-white px-2 py-1 md:px-3 md:py-1 rounded-full text-xs md:text-sm font-semibold whitespace-nowrap"><?php echo htmlspecialchars($listingType); ?></span>
                        <span class="badge <?php echo $status == 'Available' ? 'bg-green-100 text-green-600' : ($status == 'Sold' ? 'bg-red-100 text-red-600' : 'bg-yellow-100 text-yellow-600'); ?> px-2 py-1 md:px-3 md:py-1 rounded-full text-xs md:text-sm font-semibold whitespace-nowrap"><?php echo htmlspecialchars($status); ?></span>
                    </div>
                </div>
            </div>
        </div>



        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Property Images -->
                <div class="swiper-container bg-white rounded-2xl shadow-xl mb-8" data-aos="fade-up">
                    <div class="swiper main-swiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <a href="<?php echo $featuredImage; ?>" data-lightbox="property-gallery">
                                    <img src="<?php echo $featuredImage; ?>" alt="<?php echo htmlspecialchars($propertyTitle); ?>" class="w-full h-full object-cover">
                                </a>
                            </div>
                            <?php foreach ($gallery as $image): ?>
                                <div class="swiper-slide">
                                    <a href="<?php echo $image; ?>" data-lightbox="property-gallery">
                                        <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($propertyTitle); ?>" class="w-full h-full object-cover">
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                    <!-- Property Actions -->
                    <div class="property-actions">

                    </div>
                    <?php if (!empty($gallery)): ?>
                        <div class="swiper gallery-thumbs mt-4">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <img src="<?php echo $featuredImage; ?>" alt="<?php echo htmlspecialchars($propertyTitle); ?>" class="w-full h-full object-cover">
                                </div>
                                <?php foreach ($gallery as $image): ?>
                                    <div class="swiper-slide">
                                        <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($propertyTitle); ?>" class="w-full h-full object-cover">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Property Details -->
                <div class="bg-white rounded-2xl shadow-xl p-6 mb-8" data-aos="fade-up" data-aos-delay="300">
                    <h2 class="text-2xl font-bold text-dark mb-6">Property Details</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                        <div class="property-card bg-gray-50 rounded-lg p-4 text-center">
                            <i class="fas fa-bed text-accent text-2xl mb-2"></i>
                            <p class="text-gray-500 text-sm">Bedrooms</p>
                            <p class="font-bold text-lg"><?php echo $bedrooms; ?></p>
                        </div>
                        <div class="property-card bg-gray-50 rounded-lg p-4 text-center">
                            <i class="fas fa-bath text-accent text-2xl mb-2"></i>
                            <p class="text-gray-500 text-sm">Bathrooms</p>
                            <p class="font-bold text-lg"><?php echo $bathrooms; ?></p>
                        </div>
                        <div class="property-card bg-gray-50 rounded-lg p-4 text-center">
                            <i class="fas fa-ruler-combined text-accent text-2xl mb-2"></i>
                            <p class="text-gray-500 text-sm">Area</p>
                            <p class="font-bold text-lg"><?php echo $area; ?> sqft</p>
                        </div>
                        <div class="property-card bg-gray-50 rounded-lg p-4 text-center">
                            <i class="fas fa-building text-accent text-2xl mb-2"></i>
                            <p class="text-gray-500 text-sm">Property Type</p>
                            <p class="font-bold text-lg"><?php echo htmlspecialchars($type); ?></p>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-xl font-bold text-dark mb-4">Description</h3>
                        <div class="prose max-w-none text-gray-600 leading-relaxed"><?php echo $propertyContent; ?></div>
                    </div>
                </div>

                <!-- Property Features -->
                <div class="bg-white rounded-2xl shadow-xl p-6 mb-8" data-aos="fade-up" data-aos-delay="400">
                    <h2 class="text-2xl font-bold text-dark mb-6">Features & Amenities</h2>
                    <?php if (!empty($features)): ?>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
                            <?php foreach ($features as $feature): ?>
                                <div class="feature-badge flex items-center bg-gray-50 p-3 rounded-lg">
                                    <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                    <span><?php echo htmlspecialchars($feature); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500 italic mb-6">No specific features listed.</p>
                    <?php endif; ?>
                    <?php if (!empty($additionalFeatures)): ?>
                        <div class="pt-6 border-t border-gray-200">
                            <h3 class="text-xl font-bold text-dark mb-4">Additional Features</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php foreach (explode("\n", trim($additionalFeatures)) as $feature): ?>
                                    <?php if (!empty(trim($feature))): ?>
                                        <div class="feature-badge flex items-center bg-gray-50 p-3 rounded-lg">
                                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                            <span><?php echo htmlspecialchars(trim($feature)); ?></span>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Location Map -->
                <div class="bg-white rounded-2xl shadow-xl p-6 mb-8" data-aos="fade-up" data-aos-delay="500">
                    <h2 class="text-2xl font-bold text-dark mb-6">Location</h2>
                    <div class="rounded-2xl overflow-hidden shadow-md">
                        <iframe src="https://maps.google.com/maps?q=<?php echo urlencode($location); ?>&output=embed" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Contact Form -->
                <div id="contact-form" class="bg-white rounded-2xl shadow-xl p-6 mb-8" data-aos="fade-up" data-aos-delay="600">
                <div class="flex justify-end space-x-4 mb-6">

                        <!-- Contact Agent Dropdown -->
                        <div class="dropdown relative">
                            <button id="contactAgentBtn" class="bg-gradient-to-r from-primary to-accent text-white px-4 py-2 rounded-lg hover:shadow-glow transition transform hover:scale-105 flex items-center gap-2" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope"></i> Contact Agent <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div id="contactDropdown" class="dropdown-menu">
                                <?php if (!empty($contact_info['phone'])): ?>
                                    <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $contact_info['phone']); ?>" class="dropdown-item" aria-label="Call <?php echo htmlspecialchars($contact_info['phone']); ?>">
                                        <i class="fas fa-phone text-blue-600"></i> <?php echo htmlspecialchars($contact_info['phone']); ?>
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($contact_info['whatsapp'])): ?>
                                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $contact_info['whatsapp']); ?>?text=I'm interested in <?php echo urlencode($propertyTitle); ?>" target="_blank" class="dropdown-item" aria-label="WhatsApp <?php echo htmlspecialchars($contact_info['whatsapp']); ?>">
                                        <i class="fab fa-whatsapp text-green-500"></i> <?php echo htmlspecialchars($contact_info['whatsapp']); ?>
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($contact_info['email'])): ?>
                                    <a href="mailto:<?php echo $contact_info['email']; ?>?subject=Inquiry about <?php echo urlencode($propertyTitle); ?>" class="dropdown-item" aria-label="Email <?php echo htmlspecialchars($contact_info['email']); ?>">
                                        <i class="fas fa-envelope text-red-500"></i> <?php echo htmlspecialchars($contact_info['email']); ?>
                                    </a>
                                <?php endif; ?>
                                <a href="#contact-form" class="dropdown-item" aria-label="Open contact form">
                                    <i class="fas fa-comment-alt text-purple-500"></i> Contact Form
                                </a>
                            </div>
                        </div>

                        <!-- Share Dropdown -->
                        <div class="dropdown relative">
                            <button id="shareBtn" class="border border-gray-200 px-4 py-2 rounded-lg hover:bg-gray-100 transition flex items-center gap-2" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-share-alt"></i> Share
                            </button>
                            <div id="shareDropdown" class="dropdown-menu">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-500">Share via</p>
                                </div>
                                <div class="p-3 flex gap-2 flex-wrap">
                                    <a href="#" class="social-share-btn bg-[#1877f2] text-white" onclick="shareProperty('facebook')" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" class="social-share-btn bg-[#1da1f2] text-white" onclick="shareProperty('twitter')" aria-label="Share on Twitter"><i class="fab fa-twitter"></i></a>
                                    <a href="#" class="social-share-btn bg-[#25d366] text-white" onclick="shareProperty('whatsapp')" aria-label="Share on WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                    <a href="#" class="social-share-btn bg-[#0a66c2] text-white" onclick="shareProperty('linkedin')" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#" class="social-share-btn bg-[#e60023] text-white" onclick="shareProperty('pinterest')" aria-label="Share on Pinterest"><i class="fab fa-pinterest-p"></i></a>
                                </div>
                                <div class="px-4 py-2 border-t border-gray-100">
                                    <button id="copyLinkBtn" class="w-full text-left dropdown-item relative" aria-label="Copy property link">
                                        <i class="fas fa-link text-gray-500"></i> Copy Link
                                        <span id="copyTooltip" class="copy-tooltip">Copied!</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-dark mb-6">Request Information</h3>

                    <?php
                    if (isset($_POST['submit_inquiry'])) {
                        $name = mysqli_real_escape_string($con, $_POST['name']);
                        $email = mysqli_real_escape_string($con, $_POST['email']);
                        $phone = mysqli_real_escape_string($con, $_POST['phone']);
                        $message = mysqli_real_escape_string($con, $_POST['message']);

                        $create_table = "CREATE TABLE IF NOT EXISTS `property_inquiries` (
                            `id` int(11) NOT NULL AUTO_INCREMENT,
                            `property_id` int(11) NOT NULL,
                            `property_title` varchar(255) NOT NULL,
                            `name` varchar(100) NOT NULL,
                            `email` varchar(100) NOT NULL,
                            `phone` varchar(20) DEFAULT NULL,
                            `message` text NOT NULL,
                            `status` enum('new','contacted','closed') NOT NULL DEFAULT 'new',
                            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
                            PRIMARY KEY (`id`)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
                        mysqli_query($con, $create_table);

                        $sql = "INSERT INTO property_inquiries (property_id, property_title, name, email, phone, message) 
                                VALUES ('$propertyId', '$propertyTitle', '$name', '$email', '$phone', '$message')";
                        if (mysqli_query($con, $sql)) {
                            echo '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">Thank you for your inquiry! We will get back to you soon.</div>';
                        } else {
                            echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">Error submitting inquiry. Please try again.</div>';
                        }
                    }
                    ?>
                    <form action="" method="post" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Your Name</label>
                            <input type="text" name="name" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent transition" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Email Address</label>
                            <input type="email" name="email" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent transition" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Phone Number</label>
                            <input type="tel" name="phone" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Message</label>
                            <textarea rows="4" name="message" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent transition" required>I'm interested in this property. Please contact me with more information.</textarea>
                        </div>
                        <button type="submit" name="submit_inquiry" class="w-full bg-gradient-to-r from-primary to-accent text-white p-3 rounded-lg hover:shadow-glow transition transform hover:scale-105">
                            <i class="fas fa-paper-plane mr-2"></i> Send Message
                        </button>
                        <p class="text-xs text-gray-500 text-center">By submitting this form, you agree to our <a href="#" class="text-accent hover:underline">Privacy Policy</a>.</p>
                    </form>
                </div>

                <!-- Similar Properties -->
                <div class="bg-white rounded-2xl shadow-xl p-6" data-aos="fade-up" data-aos-delay="700">
                    <h3 class="text-xl font-bold text-dark mb-6">Similar Properties</h3>
                    <?php
                    $similarSql = "SELECT * FROM property WHERE id != '$propertyId' AND (property_type = '$type' OR location LIKE '%$location%') ORDER BY created_at DESC LIMIT 3";
                    $similarResult = mysqli_query($con, $similarSql);
                    if ($similarResult && mysqli_num_rows($similarResult) > 0):
                        while ($similarProp = mysqli_fetch_array($similarResult)):
                            $propId = $similarProp['id'];
                            $propTitle = $similarProp['title'];
                            $propPrice = $similarProp['price'];
                            $propImage = $similarProp['featured_image'];
                    ?>
                            <a href="propertydetail.php?title=<?php echo urlencode($propTitle); ?>&pid=<?php echo $propId; ?>" class="block mb-6 group property-card rounded-lg overflow-hidden bg-gray-50 transition">
                                <div class="flex items-center">
                                    <div class="w-24 h-24 flex-shrink-0 overflow-hidden">
                                        <img src="<?php echo $propImage; ?>" alt="<?php echo htmlspecialchars($propTitle); ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                    </div>
                                    <div class="p-3">
                                        <h4 class="font-medium text-dark group-hover:text-accent transition line-clamp-2"><?php echo htmlspecialchars($propTitle); ?></h4>
                                        <p class="text-lg font-bold bg-clip-text text-transparent bg-gradient-to-r from-primary to-accent mt-1">$<?php echo number_format($propPrice); ?></p>
                                    </div>
                                </div>
                            </a>
                        <?php
                        endwhile;
                    else:
                        ?>
                        <div class="bg-gray-50 p-6 rounded-lg text-center">
                            <i class="fas fa-home text-gray-300 text-3xl mb-2"></i>
                            <p class="text-gray-500">No similar properties found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include("include/footer.php"); ?>

    <!-- JavaScript -->
    <script src="js/jquery.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({
                duration: 800,
                once: true,
                zIndex: 10
            });
            // Initialize Swiper
            const mainSwiper = new Swiper('.main-swiper', {
                slidesPerView: 1,
                loop: true,
                effect: 'fade',
                fadeEffect: {
                    crossFade: true
                },
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev'
                },
                zIndex: 10
            });
            const galleryThumbs = new Swiper('.gallery-thumbs', {
                slidesPerView: 4,
                spaceBetween: 10,
                watchSlidesVisibility: true,
                watchSlidesProgress: true,
                breakpoints: {
                    320: {
                        slidesPerView: 2
                    },
                    480: {
                        slidesPerView: 3
                    },
                    640: {
                        slidesPerView: 4
                    }
                }
            });
            if (mainSwiper && galleryThumbs) {
                mainSwiper.controller.control = galleryThumbs;
                galleryThumbs.controller.control = mainSwiper;
            }

            // Thumbnail click
            $('.gallery-thumbs .swiper-slide').click(function() {
                mainSwiper.slideTo($(this).index());
            });

            // Lightbox
            lightbox.option({
                resizeDuration: 200,
                wrapAround: true,
                showImageNumberLabel: false
            });

            // Smooth scroll
            $('a[href^="#"]').click(function(e) {
                e.preventDefault();
                $($(this).attr('href')).get(0).scrollIntoView({
                    behavior: 'smooth'
                });
            });

            // Dropdowns
            $('#contactAgentBtn').click(function(e) {
                e.preventDefault();
                e.stopPropagation();
                $('#contactDropdown').toggleClass('active');
                $('#shareDropdown').removeClass('active');
            });
            $('#shareBtn').click(function(e) {
                e.preventDefault();
                e.stopPropagation();
                $('#shareDropdown').toggleClass('active');
                $('#contactDropdown').removeClass('active');
            });
            $('#copyLinkBtn').click(function(e) {
                e.preventDefault();
                e.stopPropagation();
                const tempInput = $('<input>').val(window.location.href).appendTo('body').select();
                document.execCommand('copy');
                tempInput.remove();
                $('#copyTooltip').addClass('active');
                setTimeout(() => $('#copyTooltip').removeClass('active'), 2000);
            });
            $(document).click(function() {
                $('.dropdown-menu').removeClass('active');
            });
            $('.dropdown-menu').click(function(e) {
                e.stopPropagation();
            });
        });

        function shareProperty(platform) {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent('<?php echo addslashes($propertyTitle); ?>');
            const description = encodeURIComponent('Check out this property: <?php echo addslashes($propertyTitle); ?> at <?php echo addslashes($location); ?>');
            const image = encodeURIComponent('<?php echo $featuredImage; ?>');
            let shareUrl = '';
            switch (platform) {
                case 'facebook':
                    shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                    break;
                case 'twitter':
                    shareUrl = `https://twitter.com/intent/tweet?text=${description}&url=${url}`;
                    break;
                case 'whatsapp':
                    shareUrl = `https://api.whatsapp.com/send?text=${description}%20${url}`;
                    break;
                case 'linkedin':
                    shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
                    break;
                case 'pinterest':
                    shareUrl = `https://pinterest.com/pin/create/button/?url=${url}&media=${image}&description=${description}`;
                    break;
            }
            window.open(shareUrl, '_blank', 'width=600,height=450');
            return false;
        }
    </script>
</body>

</html>
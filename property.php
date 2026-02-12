<?php 
ini_set('session.cache_limiter', 'public');
session_cache_limiter(false);
session_start();
include("config.php");

// Helper function to replace WordPress add_query_arg
function add_query_arg($key, $value) {
    $query = $_GET;
    $query[$key] = $value;
    return '?' . http_build_query($query);
}

// Build search query for new schema
$where = [];
$search_params = ['search' => '', 'type' => '', 'status' => '', 'city' => '', 'sort' => 'newest'];
foreach ($search_params as $key => &$value) {
    $value = isset($_GET[$key]) ? mysqli_real_escape_string($con, trim($_GET[$key])) : '';
    if (!empty($value)) {
        switch ($key) {
            case 'search':
                $where[] = "(title LIKE '%$value%' OR location LIKE '%$value%')";
                break;
            case 'type':
                $where[] = "property_type = '$value'";
                break;
            case 'status':
                $where[] = "listing_type = '$value'";
                break;
            case 'city':
                $where[] = "location LIKE '%$value%'";
                break;
        }
    }
}

// Sorting
$sort = $search_params['sort'];
$order_by = 'created_at DESC';
if ($sort == 'price_high') {
    $order_by = 'price DESC';
} elseif ($sort == 'price_low') {
    $order_by = 'price ASC';
}

// Construct query
$where_clause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
$query = "SELECT * FROM property $where_clause ORDER BY $order_by";

// Pagination
$currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$propertiesPerPage = 9;
$total_query = mysqli_query($con, "SELECT COUNT(*) as total FROM property $where_clause");
$totalAllProperties = mysqli_fetch_assoc($total_query)['total'];
$totalPages = ceil($totalAllProperties / $propertiesPerPage);
$offset = ($currentPage - 1) * $propertiesPerPage;

// Apply pagination
$query .= " LIMIT $offset, $propertiesPerPage";
$result = mysqli_query($con, $query);
$totalResults = $result ? mysqli_num_rows($result) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Properties - Homelixt Real Estate</title>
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
                        dark: '#1F2937'
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- AOS for Animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
        }
        /* Card Animations */
        .property-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .property-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15);
        }
        /* Badge Styling */
        .badge {
            display: inline-block;
            font-size: 0.75rem;
            line-height: 1.5;
        }
        /* Glow Effect */
        .shadow-glow {
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.5);
        }
        /* Gradient Background Animation */
        @keyframes bg-move {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .bg-animated {
            background: linear-gradient(45deg, #1750A8, #0F3460, #3B82F6);
            background-size: 200% 200%;
            animation: bg-move 15s ease infinite;
        }
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .property-card img {
                height: 60vw;
            }
            .text-5xl {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <div id="page-wrapper">
        <!-- Include Header -->
        <?php include("include/header.php"); ?>
        
        <!-- Hero Section -->
        <div class="relative bg-animated py-20 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-primary/20 via-secondary/10 to-accent/20"></div>
            <div class="container mx-auto px-4 relative z-10">
                <div class="text-center" data-aos="fade-up">
                    <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 ">
                        Explore Our Properties
                    </h1>
                    <div class="flex items-center justify-center text-sm text-white/80" data-aos="fade-up" data-aos-delay="100">
                        <a href="index.php" class="hover:text-accent transition">Home</a>
                        <span class="mx-2">›</span>
                        <span>Properties</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Filter Section -->
        <div class="container mx-auto px-4 -mt-12 relative z-20">
            <div class="bg-white rounded-2xl shadow-xl p-6" data-aos="fade-up" data-aos-delay="200">
                <form action="property.php" method="get" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Preserve search parameters -->
                    <?php foreach (['search', 'type', 'status', 'city'] as $param): ?>
                        <?php if (isset($_GET[$param]) && !empty($_GET[$param])): ?>
                            <input type="hidden" name="<?php echo $param; ?>" value="<?php echo htmlspecialchars($_GET[$param]); ?>">
                        <?php endif; ?>
                    <?php endforeach; ?>
                    
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Status</label>
                        <div class="relative">
                            <select name="status" class="w-full p-3 border border-gray-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-accent transition appearance-none">
                                <option value="">Any Status</option>
                                <option value="For Sale" <?php echo $search_params['status'] == 'For Sale' ? 'selected' : ''; ?>>For Sale</option>
                                <option value="For Rent" <?php echo $search_params['status'] == 'For Rent' ? 'selected' : ''; ?>>For Rent</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Property Type</label>
                        <div class="relative">
                            <select name="type" class="w-full p-3 border border-gray-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-accent transition appearance-none">
                                <option value="">Any Type</option>
                                <option value="House" <?php echo $search_params['type'] == 'House' ? 'selected' : ''; ?>>House</option>
                                <option value="Apartment" <?php echo $search_params['type'] == 'Apartment' ? 'selected' : ''; ?>>Apartment</option>
                                <option value="Plot" <?php echo $search_params['type'] == 'Plot' ? 'selected' : ''; ?>>Plot</option>
                                <option value="Commercial" <?php echo $search_params['type'] == 'Commercial' ? 'selected' : ''; ?>>Commercial</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Location</label>
                        <div class="relative">
                            <input type="text" name="city" value="<?php echo htmlspecialchars($search_params['city']); ?>" placeholder="Enter city or state" class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent transition">
                            <div class="absolute inset-y-0 right-0 flex items-center px-3">
                                <i class="fas fa-map-marker-alt text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1 opacity-0">Search</label>
                        <button type="submit" class="w-full bg-gradient-to-r from-primary to-accent text-white p-3 rounded-lg hover:shadow-glow transition transform hover:scale-105">
                            <i class="fas fa-filter mr-2"></i> Apply Filters
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Properties Grid -->
        <div class="container mx-auto px-4 py-12">
            <div class="flex flex-col md:flex-row justify-between items-center mb-8" data-aos="fade-up" data-aos-delay="300">
                <p class="text-gray-600 mb-4 md:mb-0 text-lg">
                    <?php if ($totalResults > 0): ?>
                        Showing <?php echo min($totalResults, $propertiesPerPage); ?> of <?php echo $totalAllProperties; ?> properties
                        <?php if (!empty($search_params['search'])): ?>
                            for "<?php echo htmlspecialchars($search_params['search']); ?>"
                        <?php endif; ?>
                    <?php else: ?>
                        No properties found
                    <?php endif; ?>
                </p>
                
                <div class="flex items-center gap-3">
                    <span class="text-sm font-medium text-dark sm:inline">Sort By:</span>
                    <div class="flex gap-2">
                        <a href="<?php echo add_query_arg('sort', 'price_high'); ?>" 
                           title="Price High to Low"
                           class="p-2.5 rounded-lg <?php echo $sort == 'price_high' ? 'bg-accent text-white' : 'bg-gray-100 text-dark hover:bg-gray-200'; ?> flex items-center gap-1 text-sm font-medium transition">
                            <i class="fas fa-sort-amount-down"></i>
                            <span class="hidden sm:inline">Price High</span>
                        </a>
                        <a href="<?php echo add_query_arg('sort', 'price_low'); ?>" 
                           title="Price Low to High"
                           class="p-2.5 rounded-lg <?php echo $sort == 'price_low' ? 'bg-accent text-white' : 'bg-gray-100 text-dark hover:bg-gray-200'; ?> flex items-center gap-1 text-sm font-medium transition">
                            <i class="fas fa-sort-amount-up"></i>
                            <span class="hidden sm:inline">Price Low</span>
                        </a>
                        <a href="<?php echo add_query_arg('sort', 'newest'); ?>" 
                           title="Newest First"
                           class="p-2.5 rounded-lg <?php echo $sort == 'newest' ? 'bg-accent text-white' : 'bg-gray-100 text-dark hover:bg-gray-200'; ?> flex items-center gap-1 text-sm font-medium transition">
                            <i class="fas fa-calendar-alt"></i>
                            <span class="hidden sm:inline">Newest</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php 
                if ($result && $totalResults > 0) {
                    $delay = 100;
                    while ($row = mysqli_fetch_array($result)) {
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
                    echo "<div class='col-span-3 p-8 bg-gray-50 text-center rounded-2xl' data-aos='fade-up'>";
                    echo "<i class='fas fa-search text-gray-300 text-5xl mb-4'></i>";
                    echo "<h3 class='text-xl font-bold text-dark mb-2'>No Properties Found</h3>";
                    echo "<p class='text-gray-600 mb-4'>We couldn't find any properties matching your criteria.</p>";
                    echo "<a href='property.php' class='inline-block bg-gradient-to-r from-primary to-accent text-white px-6 py-2 rounded-lg hover:shadow-glow transition'>View All Properties</a>";
                    echo "</div>";
                }
                ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalAllProperties > $propertiesPerPage): ?>
                <div class="mt-12 flex justify-center" data-aos="fade-up" data-aos-delay="400">
                    <nav aria-label="Page navigation">
                        <ul class="flex space-x-1">
                            <li>
                                <?php if ($currentPage > 1): ?>
                                    <a href="<?php echo add_query_arg('page', $currentPage - 1); ?>" class="px-3 py-2 bg-gray-100 text-dark rounded-lg hover:bg-accent hover:text-white transition">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">
                                        <i class="fas fa-chevron-left"></i>
                                    </span>
                                <?php endif; ?>
                            </li>
                            
                            <?php
                            $startPage = max(1, min($currentPage - 2, $totalPages - 4));
                            $endPage = min($startPage + 4, $totalPages);
                            for ($i = $startPage; $i <= $endPage; $i++):
                            ?>
                                <li>
                                    <a href="<?php echo add_query_arg('page', $i); ?>" 
                                       class="px-3 py-2 rounded-lg <?php echo $i == $currentPage ? 'bg-gradient-to-r from-primary to-accent text-white' : 'bg-gray-100 text-dark hover:bg-accent hover:text-white'; ?> transition">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            
                            <li>
                                <?php if ($currentPage < $totalPages): ?>
                                    <a href="<?php echo add_query_arg('page', $currentPage + 1); ?>" class="px-3 py-2 bg-gray-100 text-dark rounded-lg hover:bg-accent hover:text-white transition">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">
                                        <i class="fas fa-chevron-right"></i>
                                    </span>
                                <?php endif; ?>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Include Footer -->
        <?php include("include/footer.php"); ?>
    </div>

    <!-- JavaScript -->
    <script src="js/jquery.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true
        });

        // Search form handling
        $(document).ready(function() {
            $('.search-form').on('submit', function(e) {
                e.preventDefault();
                const formData = $(this).serialize();
                window.location.href = 'property.php?' + formData;
            });
        });
    </script>
</body>
</html>
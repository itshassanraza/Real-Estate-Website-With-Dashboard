<?php
session_start();
require("config.php");

if(!isset($_SESSION['auser'])) {
    header("location:index.php");
}

// Define predefined features array outside the form submission block so it's available for the form
$predefined_features = ['Air_Conditioning', 'Heating', 'Parking', 'Garage', 'Swimming_Pool', 
                      'Balcony', 'Gym', 'Security_System', 'Fireplace', 'Garden', 
                      'Elevator', 'Laundry_Room'];

$error = "";
$msg = "";
if(isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $content = mysqli_real_escape_string($con, $_POST['description']);
    $price = mysqli_real_escape_string($con, $_POST['price']);
    $loc = mysqli_real_escape_string($con, $_POST['location']);
    $bed = mysqli_real_escape_string($con, $_POST['bedrooms']);
    $bath = mysqli_real_escape_string($con, $_POST['bathrooms']);
    $asize = mysqli_real_escape_string($con, $_POST['area_sqft']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $listing_type = mysqli_real_escape_string($con, $_POST['listing_type']);
    $property_type = mysqli_real_escape_string($con, $_POST['property_type']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $meta_title = !empty($_POST['meta_title']) ? mysqli_real_escape_string($con, $_POST['meta_title']) : $title;
    $meta_description = !empty($_POST['meta_description']) ? mysqli_real_escape_string($con, $_POST['meta_description']) : mysqli_real_escape_string($con, $_POST['description']);
    $meta_keywords = mysqli_real_escape_string($con, $_POST['meta_keywords']);
    $additional_features = mysqli_real_escape_string($con, $_POST['additional_features']);
    
    // Process features checkboxes
    $features = [];
    foreach($predefined_features as $feature) {
        if(isset($_POST[$feature])) {
            $features[] = str_replace('_', ' ', $feature);
        }
    }
    $features_json = json_encode($features);
    
    // Create property_images directory if it doesn't exist
    $upload_dir = "../property_images";
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    // Handle image upload
    $featured_image = "";
    if(isset($_FILES['featured_image']) && $_FILES['featured_image']['name'] != "") {
        $filename = $_FILES['featured_image']['name'];
        $tempname = $_FILES['featured_image']['tmp_name'];
        $clean_filename = preg_replace('/[^A-Za-z0-9.\-]/', '_', $filename);
        $featured_image = "property_images/" . time() . "_" . $clean_filename;
        if(!move_uploaded_file($tempname, "../" . $featured_image)) {
            $error = "Failed to upload featured image. Please check directory permissions.";
        }
    }
    
    // Handle gallery images uploads
    $gallery_images = [];
    if(isset($_FILES['gallery_images'])) {
        $total_files = count($_FILES['gallery_images']['name']);
        for($i=0; $i<$total_files; $i++) {
            if($_FILES['gallery_images']['name'][$i] != "") {
                $filename = $_FILES['gallery_images']['name'][$i];
                $tempname = $_FILES['gallery_images']['tmp_name'][$i];
                $clean_filename = preg_replace('/[^A-Za-z0-9.\-]/', '_', $filename);
                $image_path = "property_images/gallery_" . time() . "_" . $i . "_" . $clean_filename;
                if(move_uploaded_file($tempname, "../" . $image_path)) {
                    $gallery_images[] = $image_path;
                }
            }
        }
    }
    $gallery_json = json_encode($gallery_images);
    
    if(empty($error)) {
        $sql = "INSERT INTO property (title, description, price, location, bedrooms, bathrooms, area_sqft, status, 
                listing_type, property_type, is_featured, meta_title, meta_description, meta_keywords, 
                featured_image, gallery_images, features, additional_features)
                VALUES ('$title', '$content', '$price', '$loc', '$bed', '$bath', 
                '$asize', '$status', '$listing_type', '$property_type', '$is_featured', 
                '$meta_title', '$meta_description', '$meta_keywords', '$featured_image', '$gallery_json', 
                '$features_json', '$additional_features')";
        $result = mysqli_query($con, $sql);
        if($result) {
            $msg = "Property Added Successfully";
        } else {
            $error = "Failed to add property: " . mysqli_error($con);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>LM HOMES | Add Property</title>
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <!-- TinyMCE -->
    <script src="assets/plugins/tinymce/tinymce.min.js"></script>
    <script src="assets/plugins/tinymce/init-tinymce.min.js"></script>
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
    <!-- Header and Sidebar -->
    <?php include("header.php"); ?>

    <!-- Main Content -->
    <div class="ml-0 md:ml-64 p-6">
        <div class="container mx-auto">
            <!-- Page Header -->
            <div class="mb-6">
                <h3 class="text-2xl font-bold text-primary">Add Property</h3>
                <nav class="text-sm text-gray-600">
                    <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / <span>Add Property</span>
                </nav>
            </div>

            <!-- Messages -->
            <?php if($msg) { ?>
                <div class="bg-green-100 text-green-700 p-4 rounded-md mb-6 flex justify-between items-center">
                    <span><strong>Success!</strong> <?php echo $msg; ?></span>
                    <button class="text-green-700" onclick="this.parentElement.remove()"><i class="fa fa-times"></i></button>
                </div>
            <?php } ?>
            <?php if($error) { ?>
                <div class="bg-red-100 text-red-700 p-4 rounded-md mb-6 flex justify-between items-center">
                    <span><strong>Error!</strong> <?php echo $error; ?></span>
                    <button class="text-red-700" onclick="this.parentElement.remove()"><i class="fa fa-times"></i></button>
                </div>
            <?php } ?>

            <!-- Form -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h4 class="text-xl font-semibold text-primary mb-4">Property Details</h4>
                <form method="post" enctype="multipart/form-data">
                    <!-- Basic Information -->
                    <h5 class="text-lg font-semibold text-gray-700 mb-3">Basic Information</h5>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Title <span class="text-red-500">*</span></label>
                            <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="title" required placeholder="Enter Property Title">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Description <span class="text-red-500">*</span></label>
                            <textarea id="description" class="w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="description" rows="10"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Property Type <span class="text-red-500">*</span></label>
                            <select class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="property_type" required>
                                <option value="">Select Type</option>
                                <option value="House">House</option>
                                <option value="Apartment">Apartment</option>
                                <option value="Plot">Plot</option>
                                <option value="Commercial">Commercial</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Listing Type <span class="text-red-500">*</span></label>
                            <select class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="listing_type" required>
                                <option value="">Select Listing Type</option>
                                <option value="For Sale">For Sale</option>
                                <option value="For Rent">For Rent</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Bedrooms <span class="text-red-500">*</span></label>
                            <input type="number" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="bedrooms" required placeholder="Enter Number of Bedrooms">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Bathrooms <span class="text-red-500">*</span></label>
                            <input type="number" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="bathrooms" required placeholder="Enter Number of Bathrooms">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Area Size <span class="text-red-500">*</span></label>
                            <input type="number" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="area_sqft" required placeholder="Enter Area in Square Feet">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Price <span class="text-red-500">*</span></label>
                            <input type="number" step="0.01" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="price" required placeholder="Enter Price">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Location <span class="text-red-500">*</span></label>
                            <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="location" required placeholder="Enter Full Address">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status <span class="text-red-500">*</span></label>
                            <select class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="status" required>
                                <option value="">Select Status</option>
                                <option value="Available">Available</option>
                                <option value="Sold">Sold</option>
                                <option value="Pending">Pending</option>
                            </select>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" class="mr-2 h-4 w-4 text-accent focus:ring-accent border-gray-300 rounded" name="is_featured" id="is_featured" value="1">
                            <label for="is_featured" class="text-sm font-medium text-gray-700">Mark as Featured Property</label>
                        </div>
                    </div>

                    <!-- Features & Amenities -->
                    <h5 class="text-lg font-semibold text-gray-700 mt-6 mb-3">Features & Amenities</h5>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Property Features</label>
                            <div class="grid grid-cols-2 gap-2 mt-2">
                                <?php foreach($predefined_features as $feature) { ?>
                                    <div class="flex items-center">
                                        <input type="checkbox" class="mr-2 h-4 w-4 text-accent focus:ring-accent border-gray-300 rounded" name="<?php echo $feature; ?>" id="<?php echo $feature; ?>">
                                        <label for="<?php echo $feature; ?>" class="text-sm text-gray-700"><?php echo str_replace('_', ' ', $feature); ?></label>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Additional Features</label>
                            <textarea class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="additional_features" rows="8" placeholder="Enter additional features, one per line"></textarea>
                            <small class="text-gray-500">Enter one feature per line</small>
                        </div>
                    </div>

                    <!-- Images -->
                    <h5 class="text-lg font-semibold text-gray-700 mt-6 mb-3">Images</h5>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Featured Image <span class="text-red-500">*</span></label>
                            <input type="file" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="featured_image" required>
                            <small class="text-gray-500">Main property image (required)</small>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Gallery Images</label>
                            <input type="file" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="gallery_images[]" multiple>
                            <small class="text-gray-500">Select multiple images for gallery (optional)</small>
                        </div>
                    </div>

                    <!-- SEO Information -->
                    <h5 class="text-lg font-semibold text-gray-700 mt-6 mb-3">SEO Information</h5>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Meta Title</label>
                            <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="meta_title" placeholder="Leave blank to use property title">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Meta Keywords</label>
                            <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="meta_keywords" placeholder="Comma separated keywords">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Meta Description</label>
                            <textarea class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="meta_description" rows="3" placeholder="Leave blank to use property description"></textarea>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="mt-6 flex space-x-4">
                        <button type="submit" name="submit" class="bg-accent text-white px-4 py-2 rounded-md hover:bg-primary">Add Property</button>
                        <a href="propertyview.php" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/plugins/tinymce/tinymce.min.js"></script>
    <script>
        // Initialize TinyMCE
        tinymce.init({
            selector: '#description',
            height: 300,
            plugins: [
                'advlist autolink lists link image charmap print preview anchor',
                'searchreplace visualblocks code fullscreen',
                'insertdatetime media table paste code help wordcount'
            ],
            toolbar: 'undo redo | formatselect | ' +
                'bold italic backcolor | alignleft aligncenter ' +
                'alignright alignjustify | bullist numlist outdent indent | ' +
                'removeformat | help',
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
        });
    </script>
</body>
</html>
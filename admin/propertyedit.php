<?php
session_start();
require("config.php");

if(!isset($_SESSION['auser'])) {
    header("location:index.php");
}

if(!isset($_GET['id'])) {
    header("Location: propertyview.php");
    exit();
}

$error = "";
$msg = "";
$id = $_GET['id'];
$sql = "SELECT * FROM property WHERE id='$id'";
$result = mysqli_query($con, $sql);

if(mysqli_num_rows($result) == 0) {
    header("Location: propertyview.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])) {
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
    
    $features = [];
    $predefined_features = ['Air_Conditioning', 'Heating', 'Parking', 'Garage', 'Swimming_Pool', 
                          'Balcony', 'Gym', 'Security_System', 'Fireplace', 'Garden', 
                          'Elevator', 'Laundry_Room'];
    foreach($predefined_features as $feature) {
        if(isset($_POST[$feature])) {
            $features[] = str_replace('_', ' ', $feature);
        }
    }
    $features_json = json_encode($features);
    
    $featured_image = $row['featured_image'];
    if(isset($_FILES['featured_image']) && $_FILES['featured_image']['name'] != "") {
        $filename = $_FILES['featured_image']['name'];
        $tempname = $_FILES['featured_image']['tmp_name'];
        $featured_image = "property_images/" . time() . "_" . $filename;
        move_uploaded_file($tempname, "../" . $featured_image);
        if($row['featured_image'] && file_exists("../" . $row['featured_image'])) {
            unlink("../" . $row['featured_image']);
        }
    }
    
    $gallery_images = json_decode($row['gallery_images'], true) ?: [];
    if(isset($_FILES['gallery_images'])) {
        $total_files = count($_FILES['gallery_images']['name']);
        for($i=0; $i<$total_files; $i++) {
            if($_FILES['gallery_images']['name'][$i] != "") {
                $filename = $_FILES['gallery_images']['name'][$i];
                $tempname = $_FILES['gallery_images']['tmp_name'][$i];
                $image_path = "property_images/gallery_" . time() . "_" . $i . "_" . $filename;
                move_uploaded_file($tempname, "../" . $image_path);
                $gallery_images[] = $image_path;
            }
        }
    }
    $gallery_json = json_encode($gallery_images);
    
    $sql = "UPDATE property SET 
            title='$title', description='$content', price='$price', location='$loc', 
            bedrooms='$bed', bathrooms='$bath', area_sqft='$asize', status='$status', 
            listing_type='$listing_type', property_type='$property_type', is_featured='$is_featured', 
            meta_title='$meta_title', meta_description='$meta_description', meta_keywords='$meta_keywords', 
            featured_image='$featured_image', gallery_images='$gallery_json', features='$features_json', 
            additional_features='$additional_features', updated_at=CURRENT_TIMESTAMP 
            WHERE id='$id'";
    
    $result = mysqli_query($con, $sql);
    if($result) {
        $msg = "Property Updated Successfully";
        $sql = "SELECT * FROM property WHERE id='$id'";
        $result = mysqli_query($con, $sql);
        $row = mysqli_fetch_assoc($result);
    } else {
        $error = "Failed to update property: " . mysqli_error($con);
    }
}

$current_features = json_decode($row['features'], true) ?: [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>LM HOMES | Edit Property</title>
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
                <h3 class="text-2xl font-bold text-primary">Edit Property</h3>
                <nav class="text-sm text-gray-600">
                    <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / 
                    <a href="propertyview.php" class="hover:text-accent">Properties</a> / 
                    <span>Edit Property</span>
                </nav>
            </div>

            <!-- Messages -->
            <?php if(isset($msg)) { ?>
                <div class="bg-green-100 text-green-700 p-4 rounded-md mb-6 flex justify-between items-center">
                    <span><strong>Success!</strong> <?php echo $msg; ?></span>
                    <button class="text-green-700" onclick="this.parentElement.remove()"><i class="fa fa-times"></i></button>
                </div>
            <?php } ?>
            <?php if(isset($error)) { ?>
                <div class="bg-red-100 text-red-700 p-4 rounded-md mb-6 flex justify-between items-center">
                    <span><strong>Error!</strong> <?php echo $error; ?></span>
                    <button class="text-red-700" onclick="this.parentElement.remove()"><i class="fa fa-times"></i></button>
                </div>
            <?php } ?>

            <!-- Form -->
            <form method="post" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-6">
                <h4 class="text-xl font-semibold text-primary mb-4">Property Details</h4>
                
                <!-- Basic Information -->
                <h5 class="text-lg font-semibold text-gray-700 mb-3">Basic Information</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Title <span class="text-red-500">*</span></label>
                        <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="title" required value="<?php echo $row['title']; ?>">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Description <span class="text-red-500">*</span></label>
                        <textarea class="tinymce w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="description" rows="10"><?php echo $row['description']; ?></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Property Type <span class="text-red-500">*</span></label>
                        <select class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="property_type" required>
                            <option value="">Select Type</option>
                            <option value="House" <?php if($row['property_type'] == 'House') echo 'selected'; ?>>House</option>
                            <option value="Apartment" <?php if($row['property_type'] == 'Apartment') echo 'selected'; ?>>Apartment</option>
                            <option value="Plot" <?php if($row['property_type'] == 'Plot') echo 'selected'; ?>>Plot</option>
                            <option value="Commercial" <?php if($row['property_type'] == 'Commercial') echo 'selected'; ?>>Commercial</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Listing Type <span class="text-red-500">*</span></label>
                        <select class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="listing_type" required>
                            <option value="">Select Listing Type</option>
                            <option value="For Sale" <?php if($row['listing_type'] == 'For Sale') echo 'selected'; ?>>For Sale</option>
                            <option value="For Rent" <?php if($row['listing_type'] == 'For Rent') echo 'selected'; ?>>For Rent</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Bedrooms <span class="text-red-500">*</span></label>
                        <input type="number" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="bedrooms" required value="<?php echo $row['bedrooms']; ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Bathrooms <span class="text-red-500">*</span></label>
                        <input type="number" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="bathrooms" required value="<?php echo $row['bathrooms']; ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Area Size <span class="text-red-500">*</span></label>
                        <input type="number" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="area_sqft" required value="<?php echo $row['area_sqft']; ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Price <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="price" required value="<?php echo $row['price']; ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Location <span class="text-red-500">*</span></label>
                        <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="location" required value="<?php echo $row['location']; ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status <span class="text-red-500">*</span></label>
                        <select class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="status" required>
                            <option value="">Select Status</option>
                            <option value="Available" <?php if($row['status'] == 'Available') echo 'selected'; ?>>Available</option>
                            <option value="Sold" <?php if($row['status'] == 'Sold') echo 'selected'; ?>>Sold</option>
                            <option value="Pending" <?php if($row['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                        </select>
                    </div>
                    <div>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" name="is_featured" id="is_featured" value="1" <?php if($row['is_featured']) echo 'checked'; ?> class="h-4 w-4 text-accent focus:ring-accent border-gray-300 rounded">
                            <span class="text-sm font-medium text-gray-700">Mark as Featured Property</span>
                        </label>
                    </div>
                </div>

                <!-- Features & Amenities -->
                <h5 class="text-lg font-semibold text-gray-700 mt-6 mb-3">Features & Amenities</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Property Features</label>
                        <div class="grid grid-cols-2 gap-4 mt-2">
                            <?php
                            $predefined_features = ['Air_Conditioning' => 'Air Conditioning', 'Heating' => 'Heating', 'Parking' => 'Parking', 'Garage' => 'Garage', 
                                                   'Swimming_Pool' => 'Swimming Pool', 'Balcony' => 'Balcony', 'Gym' => 'Gym', 'Security_System' => 'Security System', 
                                                   'Fireplace' => 'Fireplace', 'Garden' => 'Garden', 'Elevator' => 'Elevator', 'Laundry_Room' => 'Laundry Room'];
                            foreach($predefined_features as $key => $feature) {
                            ?>
                                <label class="flex items-center space-x-2">
                                    <input type="checkbox" name="<?php echo $key; ?>" id="<?php echo $key; ?>" <?php if(in_array($feature, $current_features)) echo 'checked'; ?> class="h-4 w-4 text-accent focus:ring-accent border-gray-300 rounded">
                                    <span class="text-sm text-gray-700"><?php echo $feature; ?></span>
                                </label>
                            <?php } ?>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Additional Features</label>
                        <textarea class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="additional_features" rows="8" placeholder="Enter additional features, one per line"><?php echo $row['additional_features']; ?></textarea>
                        <small class="text-gray-500">Enter one feature per line</small>
                    </div>
                </div>

                <!-- Images -->
                <h5 class="text-lg font-semibold text-gray-700 mt-6 mb-3">Images</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Featured Image</label>
                        <?php if($row['featured_image']) { ?>
                            <img src="../<?php echo $row['featured_image']; ?>" alt="Featured Image" class="mt-2 w-48 h-36 object-cover rounded">
                        <?php } ?>
                        <input type="file" class="mt-2 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="featured_image">
                        <small class="text-gray-500">Leave empty to keep current image</small>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Gallery Images</label>
                        <?php 
                        $gallery = json_decode($row['gallery_images'], true);
                        if($gallery && count($gallery) > 0) {
                            echo '<div class="grid grid-cols-3 gap-2 mt-2">';
                            foreach($gallery as $img) {
                                echo '<img src="../'.$img.'" alt="Gallery Image" class="w-full h-24 object-cover rounded">';
                            }
                            echo '</div>';
                        }
                        ?>
                        <input type="file" class="mt-2 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="gallery_images[]" multiple>
                        <small class="text-gray-500">Select multiple images to add to gallery</small>
                    </div>
                </div>

                <!-- SEO Information -->
                <h5 class="text-lg font-semibold text-gray-700 mt-6 mb-3">SEO Information</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Meta Title</label>
                        <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="meta_title" value="<?php echo $row['meta_title']; ?>" placeholder="Leave blank to use property title">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Meta Keywords</label>
                        <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="meta_keywords" value="<?php echo $row['meta_keywords']; ?>" placeholder="Comma separated keywords">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Meta Description</label>
                        <textarea class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="meta_description" rows="3" placeholder="Leave blank to use property description"><?php echo $row['meta_description']; ?></textarea>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="mt-6 flex space-x-4">
                    <button type="submit" name="update" class="bg-accent text-white px-4 py-2 rounded-md hover:bg-primary">Update Property</button>
                    <a href="propertyview.php" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/plugins/tinymce/tinymce.min.js"></script>
    <script src="assets/plugins/tinymce/init-tinymce.min.js"></script>
</body>
</html>
<?php
session_start();
require("config.php");

if(!isset($_SESSION['auser'])) {
    header("location:index.php");
}

// Initialize variables
$msg = "";
$error = "";

// Get contact settings
$sql = "SELECT * FROM contact_settings WHERE id = 1";
$result = mysqli_query($con, $sql);
$contact = mysqli_fetch_assoc($result);

// If form is submitted
if(isset($_POST['submit'])) {
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $whatsapp = mysqli_real_escape_string($con, $_POST['whatsapp']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $working_hours = mysqli_real_escape_string($con, $_POST['working_hours']);
    $map_embed = mysqli_real_escape_string($con, $_POST['map_embed']);
    $facebook = mysqli_real_escape_string($con, $_POST['facebook']);
    $twitter = mysqli_real_escape_string($con, $_POST['twitter']);
    $instagram = mysqli_real_escape_string($con, $_POST['instagram']);
    $linkedin = mysqli_real_escape_string($con, $_POST['linkedin']);
    
    // Update contact settings
    $sql = "UPDATE contact_settings SET 
            address='$address', 
            phone='$phone', 
            whatsapp='$whatsapp', 
            email='$email', 
            working_hours='$working_hours', 
            map_embed='$map_embed',
            facebook='$facebook',
            twitter='$twitter',
            instagram='$instagram',
            linkedin='$linkedin'
            WHERE id = 1";
    
    $result = mysqli_query($con, $sql);
    
    if($result) {
        $msg = "Contact information updated successfully";
        // Refresh data
        $sql = "SELECT * FROM contact_settings WHERE id = 1";
        $result = mysqli_query($con, $sql);
        $contact = mysqli_fetch_assoc($result);
    } else {
        $error = "Failed to update contact information: " . mysqli_error($con);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>LM HOMES | Contact Settings</title>
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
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
    <!-- Header and Sidebar -->
    <?php include("header.php"); ?>

    <!-- Main Content -->
    <div class="ml-0 md:ml-64 p-6">
        <div class="container mx-auto">
            <!-- Page Header -->
            <div class="mb-6">
                <h3 class="text-2xl font-bold text-primary">Contact Settings</h3>
                <nav class="text-sm text-gray-600">
                    <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / <span>Contact Settings</span>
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
            <div class="bg-white rounded-lg shadow-md p-6">
                <h4 class="text-xl font-semibold text-primary mb-4">Contact Information</h4>
                <form method="post">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Office Address</label>
                            <textarea class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="address" rows="3"><?php echo isset($contact['address']) ? $contact['address'] : ''; ?></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                            <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="phone" value="<?php echo isset($contact['phone']) ? $contact['phone'] : ''; ?>">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">WhatsApp Number</label>
                            <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="whatsapp" value="<?php echo isset($contact['whatsapp']) ? $contact['whatsapp'] : ''; ?>">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input type="email" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="email" value="<?php echo isset($contact['email']) ? $contact['email'] : ''; ?>">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Working Hours</label>
                            <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="working_hours" value="<?php echo isset($contact['working_hours']) ? $contact['working_hours'] : ''; ?>">
                            <small class="text-gray-500">Example: Monday - Friday: 9:00 AM - 5:00 PM</small>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Map Embed URL</label>
                            <textarea class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="map_embed" rows="3"><?php echo isset($contact['map_embed']) ? $contact['map_embed'] : ''; ?></textarea>
                            <small class="text-gray-500">Enter the Google Maps Embed URL</small>
                        </div>
                    </div>
                    <h5 class="text-lg font-semibold text-gray-700 mt-6 mb-3">Social Media Links</h5>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Facebook</label>
                            <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="facebook" value="<?php echo isset($contact['facebook']) ? $contact['facebook'] : ''; ?>">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Twitter</label>
                            <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="twitter" value="<?php echo isset($contact['twitter']) ? $contact['twitter'] : ''; ?>">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Instagram</label>
                            <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="instagram" value="<?php echo isset($contact['instagram']) ? $contact['instagram'] : ''; ?>">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">LinkedIn</label>
                            <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="linkedin" value="<?php echo isset($contact['linkedin']) ? $contact['linkedin'] : ''; ?>">
                        </div>
                    </div>
                    <div class="mt-6">
                        <button type="submit" name="submit" class="bg-accent text-white px-4 py-2 rounded-md hover:bg-primary">Update Contact Information</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="assets/js/jquery-3.2.1.min.js"></script>
</body>
</html>
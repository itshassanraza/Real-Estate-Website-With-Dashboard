<?php
session_start();
require("config.php");
if (!isset($_SESSION['auser'])) {
    header("location:index.php");
}

// Handle form submission
if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $position = mysqli_real_escape_string($con, $_POST['position']);
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $rating = $_POST['rating'];
    $status = isset($_POST['status']) ? 1 : 0;
    
    // Handle image upload
    $image = '';
    if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != '') {
        $image = $_FILES['image']['name'];
        $temp_name = $_FILES['image']['tmp_name'];
        $target_dir = "../uploads/testimonials/";
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $target_file = $target_dir . basename($image);
        
        // Check file type
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if($imageFileType != "jpg" && $imageFileType != "jpeg" && $imageFileType != "png") {
            $error = "<p class='alert alert-danger'>Only JPG, JPEG & PNG files are allowed.</p>";
        } else {
            // Upload file
            move_uploaded_file($temp_name, $target_file);
        }
    }
    
    // Insert into database if no errors
    if(!isset($error)) {
        $query = mysqli_query($con, "INSERT INTO testimonials (name, position, message, image, rating, status) 
                                     VALUES ('$name', '$position', '$message', '$image', '$rating', '$status')");
        if($query) {
            $msg = "<p class='alert alert-success'>Testimonial added successfully!</p>";
        } else {
            $error = "<p class='alert alert-danger'>Something went wrong. Please try again.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Homelixt - Add Testimonial</title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    
    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="assets/css/feathericon.min.css">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <!-- Main Wrapper -->
    <div class="main-wrapper">
    <?php include("header.php"); ?>
        
        <!-- Page Wrapper -->
        <div class="page-wrapper">
            <div class="content container-fluid">
                <div class="page-header">
                    <div class="row">
                        <div class="col">
                            <h3 class="page-title">Add Testimonial</h3>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="testimonials.php">Testimonials</a></li>
                                <li class="breadcrumb-item active">Add Testimonial</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <?php 
                        if(isset($error)) echo $error; 
                        if(isset($msg)) echo $msg; 
                        ?>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Add New Testimonial</h4>
                            </div>
                            <div class="card-body">
                                <form method="post" enctype="multipart/form-data">
                                    <div class="form-group row">
                                        <label class="col-form-label col-md-2">Name <span class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" name="name" class="form-control" required>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-form-label col-md-2">Position</label>
                                        <div class="col-md-10">
                                            <input type="text" name="position" class="form-control">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-form-label col-md-2">Message <span class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <textarea name="message" rows="5" class="form-control" required></textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-form-label col-md-2">Rating</label>
                                        <div class="col-md-10">
                                            <select name="rating" class="form-control">
                                                <option value="5">5 Stars (Excellent)</option>
                                                <option value="4">4 Stars (Very Good)</option>
                                                <option value="3">3 Stars (Good)</option>
                                                <option value="2">2 Stars (Fair)</option>
                                                <option value="1">1 Star (Poor)</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-form-label col-md-2">Image</label>
                                        <div class="col-md-10">
                                            <input type="file" name="image" class="form-control">
                                            <small class="form-text text-muted">Upload person's photo. Recommended size: 300x300px</small>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-form-label col-md-2">Status</label>
                                        <div class="col-md-10">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" name="status" checked> Active
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <div class="col-md-10 offset-md-2">
                                            <button type="submit" name="submit" class="btn btn-primary">Add Testimonial</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- jQuery -->
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    
    <!-- Bootstrap Core JS -->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    
    <!-- Slimscroll JS -->
    <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
</body>
</html>

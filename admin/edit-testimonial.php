<?php
session_start();
require("config.php");
if (!isset($_SESSION['auser'])) {
    header("location:index.php");
}

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: testimonials.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($con, "SELECT * FROM testimonials WHERE id='$id'");
if (mysqli_num_rows($query) == 0) {
    header("Location: testimonials.php");
    exit;
}
$row = mysqli_fetch_array($query);

// Handle form submission
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $position = mysqli_real_escape_string($con, $_POST['position']);
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $rating = $_POST['rating'];
    $status = isset($_POST['status']) ? 1 : 0;
    
    // Handle image upload
    if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != '') {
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
        if ($imageFileType != "jpg" && $imageFileType != "jpeg" && $imageFileType != "png") {
            $error = "<p class='alert alert-danger'>Only JPG, JPEG & PNG files are allowed.</p>";
        } else {
            // Remove old image if exists
            if (!empty($row['image'])) {
                $old_image = "../uploads/testimonials/" . $row['image'];
                if (file_exists($old_image)) {
                    unlink($old_image);
                }
            }
            
            // Upload new image
            move_uploaded_file($temp_name, $target_file);
            
            // Update database with new image
            mysqli_query($con, "UPDATE testimonials SET name='$name', position='$position', 
                                message='$message', image='$image', rating='$rating', status='$status' 
                                WHERE id='$id'");
        }
    } else {
        // Update without changing the image
        mysqli_query($con, "UPDATE testimonials SET name='$name', position='$position', 
                            message='$message', rating='$rating', status='$status' 
                            WHERE id='$id'");
    }
    
    if (!isset($error)) {
        $msg = "<p class='alert alert-success'>Testimonial updated successfully!</p>";
        // Refresh row data
        $query = mysqli_query($con, "SELECT * FROM testimonials WHERE id='$id'");
        $row = mysqli_fetch_array($query);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Homelixt - Edit Testimonial</title>
    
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
                            <h3 class="page-title">Edit Testimonial</h3>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="testimonials.php">Testimonials</a></li>
                                <li class="breadcrumb-item active">Edit Testimonial</li>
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
                                <h4 class="card-title">Edit Testimonial</h4>
                            </div>
                            <div class="card-body">
                                <form method="post" enctype="multipart/form-data">
                                    <div class="form-group row">
                                        <label class="col-form-label col-md-2">Name <span class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-form-label col-md-2">Position</label>
                                        <div class="col-md-10">
                                            <input type="text" name="position" class="form-control" value="<?php echo $row['position']; ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-form-label col-md-2">Message <span class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <textarea name="message" rows="5" class="form-control" required><?php echo $row['message']; ?></textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-form-label col-md-2">Rating</label>
                                        <div class="col-md-10">
                                            <select name="rating" class="form-control">
                                                <option value="5" <?php if($row['rating'] == 5) echo "selected"; ?>>5 Stars (Excellent)</option>
                                                <option value="4" <?php if($row['rating'] == 4) echo "selected"; ?>>4 Stars (Very Good)</option>
                                                <option value="3" <?php if($row['rating'] == 3) echo "selected"; ?>>3 Stars (Good)</option>
                                                <option value="2" <?php if($row['rating'] == 2) echo "selected"; ?>>2 Stars (Fair)</option>
                                                <option value="1" <?php if($row['rating'] == 1) echo "selected"; ?>>1 Star (Poor)</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-form-label col-md-2">Image</label>
                                        <div class="col-md-10">
                                            <input type="file" name="image" class="form-control">
                                            <?php if(!empty($row['image'])) { ?>
                                                <div class="mt-2">
                                                    <img src="../uploads/testimonials/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" width="100" height="100" style="object-fit:cover; border-radius:50%;">
                                                </div>
                                            <?php } ?>
                                            <small class="form-text text-muted">Upload new image only if you want to change the current one.</small>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-form-label col-md-2">Status</label>
                                        <div class="col-md-10">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" name="status" <?php if($row['status'] == 1) echo "checked"; ?>> Active
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <div class="col-md-10 offset-md-2">
                                            <button type="submit" name="update" class="btn btn-primary">Update Testimonial</button>
                                            <a href="testimonials.php" class="btn btn-secondary">Cancel</a>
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

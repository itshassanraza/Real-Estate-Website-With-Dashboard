<?php
session_start();
require("config.php");

if(!isset($_SESSION['auser'])) {
    header("location:index.php");
}

if(isset($_POST['update'])) {
    $aid = $_GET['id'];
    $title = mysqli_real_escape_string($con, $_POST['utitle']);
    $content = mysqli_real_escape_string($con, $_POST['ucontent']);
    $aimage = $_FILES['aimage']['name'];
    $temp_name1 = $_FILES['aimage']['tmp_name'];

    if($aimage) {
        move_uploaded_file($temp_name1, "upload/$aimage");
    } else {
        $sql = "SELECT image FROM about WHERE id = $aid";
        $result = mysqli_query($con, $sql);
        $row = mysqli_fetch_assoc($result);
        $aimage = $row['image'];
    }

    $sql = "UPDATE about SET title = '$title', content = '$content', image = '$aimage' WHERE id = $aid";
    $result = mysqli_query($con, $sql);
    if($result) {
        $msg = "About Updated Successfully";
        header("Location: aboutview.php?msg=$msg");
    } else {
        $msg = "About Not Updated";
        header("Location: aboutview.php?msg=$msg");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>LM HOMES | Edit About</title>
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
                <h3 class="text-2xl font-bold text-primary">Edit About</h3>
                <nav class="text-sm text-gray-600">
                    <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / 
                    <a href="aboutview.php" class="hover:text-accent">About</a> / 
                    <span>Edit About</span>
                </nav>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h4 class="text-xl font-semibold text-primary mb-4">About Us</h4>
                <?php 
                $aid = $_GET['id'];
                $sql = "SELECT * FROM about WHERE id = $aid";
                $result = mysqli_query($con, $sql);
                while($row = mysqli_fetch_array($result)) {
                ?>
                <form method="post" enctype="multipart/form-data">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Title <span class="text-red-500">*</span></label>
                            <input type="text" class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="utitle" required value="<?php echo $row['title']; ?>">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Content <span class="text-red-500">*</span></label>
                            <textarea class="tinymce w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="ucontent" rows="10"><?php echo $row['content']; ?></textarea>></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Image <span class="text-red-500">*</span></label>
                            <img src="upload/<?php echo $row['image']; ?>" alt="About Image" class="mt-2 w-48 h-36 object-cover rounded">
                            <input type="file" class="mt-2 w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="aimage">
                            <small class="text-gray-500">Leave empty to keep current image</small>
                        </div>
                    </div>
                    <div class="mt-6 flex space-x-4">
                        <button type="submit" name="update" class="bg-accent text-white px-4 py-2 rounded-md hover:bg-primary">Update About</button>
                        <a href="aboutview.php" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">Cancel</a>
                    </div>
                </form>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/plugins/tinymce/tinymce.min.js"></script>
    <script>
        // Initialize TinyMCE
        tinymce.init({
            selector: '#content-editor',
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
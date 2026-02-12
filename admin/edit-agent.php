<?php
session_start();
require("config.php");
if (!isset($_SESSION['auser'])) {
    header("location:index.php");
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("location:useragent.php");
    exit;
}

$uid = $_GET['id'];
$query = mysqli_query($con, "SELECT * FROM user WHERE uid='$uid' AND utype='agent'");
if (mysqli_num_rows($query) == 0) {
    header("location:useragent.php");
    exit;
}
$agent = mysqli_fetch_array($query);

if (isset($_POST['edit_agent'])) {
    $uname = mysqli_real_escape_string($con, $_POST['uname']);
    $uemail = mysqli_real_escape_string($con, $_POST['uemail']);
    $uphone = mysqli_real_escape_string($con, $_POST['uphone']);
    $bio = mysqli_real_escape_string($con, $_POST['bio']);
    
    $check = mysqli_query($con, "SELECT uemail FROM user WHERE uemail='$uemail' AND uid!='$uid'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Email already exists.";
    } else {
        $image = $agent['uimage'];
        if (isset($_FILES['uimage']['name']) && $_FILES['uimage']['name'] != '') {
            $image = time() . '_' . $_FILES['uimage']['name'];
            $temp_name = $_FILES['uimage']['tmp_name'];
            $target_dir = "user/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $target_file = $target_dir . basename($image);
            if (move_uploaded_file($temp_name, $target_file)) {
                if (!empty($agent['uimage']) && file_exists("user/{$agent['uimage']}")) {
                    unlink("user/{$agent['uimage']}");
                }
            } else {
                $error = "Error uploading image.";
            }
        }
        
        if (!isset($error)) {
            $query = "UPDATE user SET uname='$uname', uemail='$uemail', uphone='$uphone', uimage='$image', bio='$bio' WHERE uid='$uid'";
            if (mysqli_query($con, $query)) {
                header("location:useragent.php?msg=Agent updated successfully");
                exit;
            } else {
                $error = "Error updating agent.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homelixt - Edit Agent</title>
    <link rel="shortcut icon" href="assets/img/favicon.png">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A',
                        secondary: '#F3F4F6',
                        accent: '#3B82F6'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Header and Sidebar -->
    <?php include("header.php"); ?>
    
    <!-- Main Content -->
    <div class="ml-0 md:ml-64 p-6">
        <div class="container mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-primary">Edit Agent</h3>
                    <nav class="text-sm text-gray-600">
                        <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / <a href="useragent.php" class="hover:text-accent">Agents</a> / Edit Agent
                    </nav>
                </div>
                <a href="useragent.php" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">Back to Agents</a>
            </div>
            
            <?php if(isset($error)): ?>
                <div class="alert bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    <p><?php echo $error; ?></p>
                </div>
            <?php endif; ?>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <form method="post" enctype="multipart/form-data" class="space-y-6" id="edit-agent-form">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                            <input type="text" name="uname" value="<?php echo $agent['uname']; ?>" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" placeholder="John Doe">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="uemail" value="<?php echo $agent['uemail']; ?>" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" placeholder="john.doe@example.com">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <input type="tel" name="uphone" value="<?php echo $agent['uphone']; ?>" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" placeholder="+1 123-456-7890">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                            <textarea name="bio" rows="4" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary"><?php echo $agent['bio']; ?></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Profile Image</label>
                            <input type="file" name="uimage" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-blue-900">
                            <?php if (!empty($agent['uimage'])): ?>
                                <img src="user/<?php echo $agent['uimage']; ?>" class="image-preview" alt="Current Image">
                            <?php endif; ?>
                            <p class="mt-1 text-sm text-gray-500">Recommended size: 200x200 pixels</p>
                            <img id="image-preview" class="image-preview hidden" alt="Preview">
                        </div>
                    </div>
                    <div class="flex justify-end gap-4">
                        <button type="reset" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">Reset</button>
                        <button type="submit" name="edit_agent" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition">Update Agent</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('input[name="uimage"]').change(function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#image-preview').attr('src', e.target.result).removeClass('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });

            $('#edit-agent-form').on('submit', function(e) {
                if (!this.checkValidity()) {
                    e.preventDefault();
                    $(this).find(':invalid').first().focus();
                } else {
                    $(this).find('button[type="submit"]').addClass('opacity-50 cursor-not-allowed').html('<i class="fas fa-spinner fa-spin mr-2"></i>Updating...');
                }
            });
        });
    </script>
</body>
</html>
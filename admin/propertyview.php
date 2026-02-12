<?php
session_start();
require("config.php");

if(!isset($_SESSION['auser'])) {
    header("location:index.php");
}

// Handle property delete
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "SELECT featured_image, gallery_images FROM property WHERE id='$id'";
    $result = mysqli_query($con, $sql);
    if(mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if(!empty($row['featured_image']) && file_exists('../'.$row['featured_image'])) {
            unlink('../'.$row['featured_image']);
        }
        $gallery = json_decode($row['gallery_images'], true);
        if($gallery) {
            foreach($gallery as $img) {
                if(file_exists('../'.$img)) {
                    unlink('../'.$img);
                }
            }
        }
    }
    $sql = "DELETE FROM property WHERE id='$id'";
    $result = mysqli_query($con, $sql);
    if($result) {
        $msg = "Property deleted successfully";
    } else {
        $error = "Failed to delete property";
    }
}

// Function to check if table exists
function tableExists($con, $table) {
    $check = mysqli_query($con, "SHOW TABLES LIKE '$table'");
    return mysqli_num_rows($check) > 0;
}

$propertyTableExists = tableExists($con, 'property');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>LM HOMES | Property</title>
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="assets/plugins/datatables/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/plugins/datatables/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/plugins/datatables/select.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/plugins/datatables/buttons.bootstrap4.min.css">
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
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-primary">Property</h3>
                    <nav class="text-sm text-gray-600">
                        <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / <span>Property</span>
                    </nav>
                </div>
                <a href="propertyadd.php" class="bg-accent text-white px-4 py-2 rounded-md hover:bg-primary transition flex items-center">
                    <i class="fa fa-plus mr-2"></i> Add Property
                </a>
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
            <?php if(!$propertyTableExists) { ?>
                <div class="bg-yellow-100 text-yellow-700 p-4 rounded-md mb-6 flex justify-between items-center">
                    <span><strong>Database Setup Required!</strong> The property table does not exist in your database. Please run the database setup script first.</span>
                    <a href="setup_database.php" class="bg-yellow-500 text-white px-3 py-1 rounded-md hover:bg-yellow-600">Run Database Setup</a>
                </div>
            <?php } ?>

            <!-- Property List -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h4 class="text-xl font-semibold text-primary mb-4">Property List</h4>
                <div class="overflow-x-auto">
                    <table class="w-full datatable">
                        <thead>
                            <tr class="bg-secondary text-gray-600 text-left">
                                <th class="p-3">ID</th>
                                <th class="p-3">Image</th>
                                <th class="p-3">Title</th>
                                <th class="p-3">Type</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Price</th>
                                <th class="p-3">Location</th>
                                <th class="p-3">Featured</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if($propertyTableExists) {
                                $query = mysqli_query($con, "SELECT * FROM property ORDER BY id DESC");
                                if($query && mysqli_num_rows($query) > 0) {
                                    while ($row = mysqli_fetch_array($query)) {
                            ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3"><?php echo $row['id']; ?></td>
                                    <td class="p-3">
                                        <img src="../<?php echo !empty($row['featured_image']) ? $row['featured_image'] : 'property_images/no-image.png'; ?>" alt="Property" class="w-20 h-15 object-cover rounded">
                                    </td>
                                    <td class="p-3"><?php echo $row['title']; ?></td>
                                    <td class="p-3"><?php echo $row['property_type']; ?></td>
                                    <td class="p-3">
                                        <?php 
                                        if($row['status'] == 'Available') {
                                            echo '<span class="bg-green-100 text-green-700 px-2 py-1 rounded">Available</span>';
                                        } else if($row['status'] == 'Sold') {
                                            echo '<span class="bg-red-100 text-red-700 px-2 py-1 rounded">Sold</span>';
                                        } else {
                                            echo '<span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded">Pending</span>';
                                        }
                                        ?>
                                    </td>
                                    <td class="p-3"><?php echo number_format($row['price'], 2); ?></td>
                                    <td class="p-3"><?php echo $row['location']; ?></td>
                                    <td class="p-3">
                                        <?php 
                                        if($row['is_featured'] == 1) {
                                            echo '<span class="bg-blue-100 text-blue-700 px-2 py-1 rounded">Featured</span>';
                                        } else {
                                            echo '<span class="bg-gray-100 text-gray-700 px-2 py-1 rounded">No</span>';
                                        }
                                        ?>
                                    </td>
                                    <td class="p-3 text-right flex justify-end space-x-2">
                                        <a href="propertyedit.php?id=<?php echo $row['id']; ?>" class="bg-accent text-white px-3 py-1 rounded hover:bg-primary"><i class="fa fa-pencil-square-o"></i></a>
                                        <button data-bs-toggle="modal" data-bs-target="#delete_property_<?php echo $row['id']; ?>" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"><i class="fa fa-trash-o"></i></button>
                                        <!-- Delete Modal -->
                                        <div class="modal hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center" id="delete_property_<?php echo $row['id']; ?>">
                                            <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
                                                <div class="flex justify-between items-center mb-4">
                                                    <h5 class="text-lg font-semibold text-primary">Confirm Delete</h5>
                                                    <button data-bs-dismiss="modal" class="text-gray-500 hover:text-gray-700"><i class="fa fa-times"></i></button>
                                                </div>
                                                <div class="mb-4">
                                                    <p>Are you sure you want to delete this property?</p>
                                                    <p class="font-semibold"><?php echo $row['title']; ?></p>
                                                    <p class="text-red-600">This action cannot be undone!</p>
                                                </div>
                                                <div class="flex justify-end space-x-2">
                                                    <button data-bs-dismiss="modal" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Cancel</button>
                                                    <a href="propertyview.php?delete=<?php echo $row['id']; ?>" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Delete</a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php 
                                    }
                                } else {
                            ?>
                                <tr>
                                    <td colspan="9" class="p-3 text-center text-gray-500">No properties found</td>
                                </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="9" class="p-3 text-center text-gray-500">Database table not found. Please run the setup script.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="assets/plugins/datatables/dataTables.responsive.min.js"></script>
    <script src="assets/plugins/datatables/responsive.bootstrap4.min.js"></script>
    <script src="assets/plugins/datatables/dataTables.select.min.js"></script>
    <script src="assets/plugins/datatables/dataTables.buttons.min.js"></script>
    <script src="assets/plugins/datatables/buttons.bootstrap4.min.js"></script>
    <script src="assets/plugins/datatables/buttons.html5.min.js"></script>
    <script src="assets/plugins/datatables/buttons.flash.min.js"></script>
    <script src="assets/plugins/datatables/buttons.print.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.datatable').DataTable({
                "bFilter": true,
                "columnDefs": [
                    { "targets": [1, 8], "orderable": false }
                ]
            });
            // Modal handling
            $('[data-bs-toggle="modal"]').on('click', function() {
                const target = $(this).data('bs-target');
                $(target).removeClass('hidden');
            });
            $('[data-bs-dismiss="modal"]').on('click', function() {
                $(this).closest('.modal').addClass('hidden');
            });
        });
    </script>
</body>
</html>
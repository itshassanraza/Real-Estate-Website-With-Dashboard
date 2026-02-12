<?php
session_start();
require("config.php");

if(!isset($_SESSION['auser'])) {
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>LM HOMES | Admin</title>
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
                    <h3 class="text-2xl font-bold text-primary">Admin Management</h3>
                    <nav class="text-sm text-gray-600">
                        <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / <span>Admin</span>
                    </nav>
                </div>
            </div>

            <!-- Messages -->
            <?php if(isset($_GET['msg'])) { ?>
                <div class="bg-green-100 text-green-700 p-4 rounded-md mb-6 flex justify-between items-center">
                    <span><strong>Success!</strong> <?php echo $_GET['msg']; ?></span>
                    <button class="text-green-700" onclick="this.parentElement.remove()"><i class="fa fa-times"></i></button>
                </div>
            <?php } ?>

            <!-- Admin List -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h4 class="text-xl font-semibold text-primary mb-4">Admin List</h4>
                <div class="overflow-x-auto">
                    <table class="w-full datatable">
                        <thead>
                            <tr class="bg-secondary text-gray-600 text-left">
                                <th class="p-3">ID</th>
                                <th class="p-3">Name</th>
                                <th class="p-3">Email</th>
                                <th class="p-3">Date of Birth</th>
                                <th class="p-3">Phone</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($con, "SELECT * FROM admin");
                            $cnt = 1;
                            while($row = mysqli_fetch_row($query)) {
                            ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3"><?php echo $cnt; ?></td>
                                    <td class="p-3"><?php echo $row[1]; ?></td>
                                    <td class="p-3"><?php echo $row[2]; ?></td>
                                    <td class="p-3"><?php echo $row[4]; ?></td>
                                    <td class="p-3"><?php echo $row[5]; ?></td>
                                    <td class="p-3 text-right">
                                        <button data-bs-toggle="modal" data-bs-target="#delete_admin_<?php echo $row[0]; ?>" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"><i class="fa fa-trash-o"></i></button>
                                        <!-- Delete Modal -->
                                        <div class="modal hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center" id="delete_admin_<?php echo $row[0]; ?>">
                                            <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
                                                <div class="flex justify-between items-center mb-4">
                                                    <h5 class="text-lg font-semibold text-primary">Confirm Delete</h5>
                                                    <button data-bs-dismiss="modal" class="text-gray-500 hover:text-gray-700"><i class="fa fa-times"></i></button>
                                                </div>
                                                <div class="mb-4">
                                                    <p>Are you sure you want to delete this admin?</p>
                                                    <p class="font-semibold"><?php echo $row[1]; ?></p>
                                                    <p class="text-red-600">This action cannot be undone!</p>
                                                </div>
                                                <div class="flex justify-end space-x-2">
                                                    <button data-bs-dismiss="modal" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Cancel</button>
                                                    <a href="admindelete.php?id=<?php echo $row[0]; ?>" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Delete</a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                $cnt++;
                            }
                            ?>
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
                    { "targets": [5], "orderable": false }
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

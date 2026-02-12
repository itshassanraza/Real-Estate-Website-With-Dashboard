<?php
session_start();
require("config.php");
if (!isset($_SESSION['auser'])) {
    header("location:index.php");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = mysqli_query($con, "SELECT * FROM testimonials WHERE id='$id'");
    $row = mysqli_fetch_array($query);
    if (!empty($row['image'])) {
        $imgPath = "../Uploads/testimonials/" . $row['image'];
        if (file_exists($imgPath)) {
            unlink($imgPath);
        }
    }
    mysqli_query($con, "DELETE FROM testimonials WHERE id='$id'");
    $msg = "Testimonial deleted successfully";
}

if (isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    mysqli_query($con, "UPDATE testimonials SET status='$status' WHERE id='$id'");
    $msg = "Testimonial status updated successfully";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homelixt - Testimonials</title>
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
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.tailwindcss.min.css">
    
    <style>
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 20px;
        }
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 20px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 2px;
            bottom: 2px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: #1E3A8A;
        }
        input:checked + .slider:before {
            transform: translateX(20px);
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Header and Sidebar -->
    <?php include("header.php"); ?>
    
    <!-- Main Content -->
    <div class="ml-0 md:ml-64 p-6">
        <div class="container mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-primary">Testimonials</h3>
                    <nav class="text-sm text-gray-600">
                        <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / Testimonials
                    </nav>
                </div>
                <a href="add-testimonial.php" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition flex items-center">
                    <i class="fas fa-plus mr-2"></i> Add New
                </a>
            </div>
            
            <?php if(isset($msg)): ?>
                <div class="alert bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p><?php echo $msg; ?></p>
                </div>
            <?php endif; ?>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex flex-col sm:flex-row gap-4 mb-4">
                    <input type="text" id="search" class="w-full sm:w-64 border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" placeholder="Search by name...">
                    <select id="status-filter" class="w-full sm:w-40 border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary">
                        <option value="">All Statuses</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                <div class="overflow-x-auto">
                    <table id="testimonials-table" class="w-full">
                        <thead>
                            <tr class="bg-gray-50 text-left text-sm font-semibold text-gray-600">
                                <th class="p-3">#</th>
                                <th class="p-3">Image</th>
                                <th class="p-3">Name</th>
                                <th class="p-3">Position</th>
                                <th class="p-3">Message</th>
                                <th class="p-3">Rating</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Created</th>
                                <th class="p-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($con, "SELECT * FROM testimonials ORDER BY created_at DESC");
                            $count = 1;
                            while($row = mysqli_fetch_array($query)):
                            ?>
                                <tr class="border-b">
                                    <td class="p-3"><?php echo $count; ?></td>
                                    <td class="p-3">
                                        <img src="<?php echo !empty($row['image']) ? "../Uploads/testimonials/{$row['image']}" : 'assets/img/avatar.jpg'; ?>" class="w-12 h-12 rounded-full object-cover">
                                    </td>
                                    <td class="p-3"><?php echo $row['name']; ?></td>
                                    <td class="p-3"><?php echo $row['position']; ?></td>
                                    <td class="p-3"><?php echo substr($row['message'], 0, 50) . '...'; ?></td>
                                    <td class="p-3">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star <?php echo $i <= $row['rating'] ? 'text-yellow-400' : 'text-gray-300'; ?>"></i>
                                        <?php endfor; ?>
                                    </td>
                                    <td class="p-3">
                                        <label class="toggle-switch">
                                            <input type="checkbox" <?php echo $row['status'] == 1 ? 'checked' : ''; ?> onchange="updateStatus(<?php echo $row['id']; ?>, this.checked)">
                                            <span class="slider"></span>
                                        </label>
                                    </td>
                                    <td class="p-3"><?php echo date('d-m-Y', strtotime($row['created_at'])); ?></td>
                                    <td class="p-3">
                                        <div class="relative">
                                            <button class="text-gray-500 hover:text-primary focus:outline-none" onclick="toggleDropdown(<?php echo $row['id']; ?>)">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <div id="dropdown-<?php echo $row['id']; ?>" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10">
                                                <a href="edit-testimonial.php?id=<?php echo $row['id']; ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"><i class="fas fa-edit mr-2"></i>Edit</a>
                                                <a href="#" onclick="confirmDelete(<?php echo $row['id']; ?>)" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100"><i class="fas fa-trash mr-2"></i>Delete</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php $count++; endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div id="delete-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <h3 class="text-lg font-semibold mb-4">Confirm Deletion</h3>
            <p class="text-gray-600 mb-6">Are you sure you want to delete this testimonial? This action cannot be undone.</p>
            <div class="flex justify-end gap-4">
                <button onclick="closeModal()" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">Cancel</button>
                <a id="delete-link" href="#" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">Delete</a>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.tailwindcss.min.js"></script>
    <script>
        $(document).ready(function() {
            const table = $('#testimonials-table').DataTable({
                responsive: true,
                dom: 'frtip',
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
            });

            $('#search').on('keyup', function() {
                table.search(this.value).draw();
            });

            $('#status-filter').on('change', function() {
                const status = this.value;
                table.column(6).search(status).draw();
            });
        });

        function toggleDropdown(id) {
            $(`#dropdown-${id}`).toggleClass('hidden');
        }

        function updateStatus(id, checked) {
            window.location.href = `testimonials.php?id=${id}&status=${checked ? 1 : 0}`;
        }

        function confirmDelete(id) {
            $('#delete-modal').removeClass('hidden');
            $('#delete-link').attr('href', `testimonials.php?delete=${id}`);
        }

        function closeModal() {
            $('#delete-modal').addClass('hidden');
        }

        $(document).click(function(e) {
            if (!$(e.target).closest('.relative').length) {
                $('.dropdown').addClass('hidden');
            }
        });
    </script>
</body>
</html>
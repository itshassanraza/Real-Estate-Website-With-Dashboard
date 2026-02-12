<?php
session_start();
require("config.php");
if (!isset($_SESSION['auser'])) {
    header("location:index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homelixt - Agents</title>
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
        .dropdown {
            transition: opacity 0.2s ease;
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
                    <h3 class="text-2xl font-bold text-primary">Agents</h3>
                    <nav class="text-sm text-gray-600">
                        <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / Agents
                    </nav>
                </div>
                <a href="add-agent.php" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition flex items-center">
                    <i class="fas fa-plus mr-2"></i> Add Agent
                </a>
            </div>
            
            <?php if(isset($_GET['msg'])): ?>
                <div class="alert bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p><?php echo $_GET['msg']; ?></p>
                </div>
            <?php endif; ?>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="overflow-x-auto">
                    <table id="agents-table" class="w-full">
                        <thead>
                            <tr class="bg-gray-50 text-left text-sm font-semibold text-gray-600">
                                <th class="p-3">ID</th>
                                <th class="p-3">Avatar</th>
                                <th class="p-3">Name</th>
                                <th class="p-3">Email</th>
                                <th class="p-3">Phone</th>
                                <th class="p-3">Type</th>
                                <th class="p-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($con, "SELECT * FROM user WHERE utype='agent'");
                            $cnt = 1;
                            while($row = mysqli_fetch_array($query)):
                            ?>
                                <tr class="border-b">
                                    <td class="p-3"><?php echo $cnt; ?></td>
                                    <td class="p-3">
                                        <img src="<?php echo !empty($row['uimage']) ? "user/{$row['uimage']}" : 'assets/img/avatar.jpg'; ?>" class="w-12 h-12 rounded-full object-cover">
                                    </td>
                                    <td class="p-3"><?php echo $row['uname']; ?></td>
                                    <td class="p-3"><?php echo $row['uemail']; ?></td>
                                    <td class="p-3"><?php echo $row['uphone']; ?></td>
                                    <td class="p-3"><?php echo $row['utype']; ?></td>
                                    <td class="p-3">
                                        <div class="relative">
                                            <button class="text-gray-500 hover:text-primary focus:outline-none" onclick="toggleDropdown(<?php echo $row['uid']; ?>)">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <div id="dropdown-<?php echo $row['uid']; ?>" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10 dropdown">
                                                <a href="edit-agent.php?id=<?php echo $row['uid']; ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"><i class="fas fa-edit mr-2"></i>Edit</a>
                                                <a href="#" onclick="confirmDelete(<?php echo $row['uid']; ?>)" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100"><i class="fas fa-trash mr-2"></i>Delete</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php $cnt++; endwhile; ?>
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
            <p class="text-gray-600 mb-6">Are you sure you want to delete this agent? This action cannot be undone.</p>
            <div class="flex justify-end gap-4">
                <button onclick="closeModal()" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">Cancel</button>
                <a id="delete-link" href="#" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">Delete</a>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.tailwindcss.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#agents-table').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
            });
        });

        function toggleDropdown(id) {
            $(`#dropdown-${id}`).toggleClass('hidden');
        }

        function confirmDelete(id) {
            $('#delete-modal').removeClass('hidden');
            $('#delete-link').attr('href', `useragentdelete.php?id=${id}`);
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
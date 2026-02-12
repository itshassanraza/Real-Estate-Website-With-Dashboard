<?php
session_start();
require("config.php");

if(!isset($_SESSION['auser'])) {
    header("location:index.php");
}

// Update inquiry status
if(isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];
    if(in_array($status, ['new', 'contacted', 'closed'])) {
        $sql = "UPDATE property_inquiries SET status = '$status' WHERE id = $id";
        mysqli_query($con, $sql);
        header("location:inquiries.php");
        exit;
    }
}

// Delete inquiry
if(isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $sql = "DELETE FROM property_inquiries WHERE id = $id";
    mysqli_query($con, $sql);
    header("location:inquiries.php");
    exit;
}

// Get total count of inquiries
$sql = "SELECT COUNT(*) as total FROM property_inquiries";
$result = mysqli_query($con, $sql);
$data = mysqli_fetch_assoc($result);
$total_inquiries = $data ? $data['total'] : 0;

// Pagination settings
$results_per_page = 10;
$total_pages = ceil($total_inquiries / $results_per_page);
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$page = max(1, min($page, max($total_pages, 1)));
$start_from = ($page - 1) * $results_per_page;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>LM HOMES | Property Inquiries</title>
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
    <style>
        .status-badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-new {
            background-color: #dc2626; /* Red */
            color: white;
        }
        .status-contacted {
            background-color: #eab308; /* Yellow */
            color: white;
        }
        .status-closed {
            background-color: #16a34a; /* Green */
            color: white;
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Header and Sidebar -->
    <?php include("header.php"); ?>

    <!-- Main Content -->
    <div class="ml-0 md:ml-64 p-6">
        <div class="container mx-auto">
            <!-- Page Header -->
            <div class="mb-6">
                <h3 class="text-2xl font-bold text-primary">Property Inquiries</h3>
                <nav class="text-sm text-gray-600">
                    <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / <span>Property Inquiries</span>
                </nav>
            </div>

            <!-- Search and Filters -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h4 class="text-xl font-semibold text-primary mb-4">Inquiries Management</h4>
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="w-full md:w-1/2">
                        <input type="text" id="searchInput" class="w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" placeholder="Search inquiries by name, email, phone or property...">
                    </div>
                    <div class="flex gap-2">
                        <span class="status-badge status-new">New</span>
                        <span class="status-badge status-contacted">Contacted</span>
                        <span class="status-badge status-closed">Closed</span>
                    </div>
                </div>
            </div>

            <!-- Inquiries List -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <?php
                $sql = "SELECT * FROM property_inquiries ORDER BY created_at DESC LIMIT $start_from, $results_per_page";
                $result = mysqli_query($con, $sql);
                if($result && mysqli_num_rows($result) > 0) {
                    while($inquiry = mysqli_fetch_assoc($result)) {
                        $statusClass = '';
                        switch($inquiry['status']) {
                            case 'new': $statusClass = 'status-new'; break;
                            case 'contacted': $statusClass = 'status-contacted'; break;
                            case 'closed': $statusClass = 'status-closed'; break;
                        }
                ?>
                    <div class="border-l-4 <?php echo $inquiry['status'] == 'new' ? 'border-red-500' : ($inquiry['status'] == 'contacted' ? 'border-yellow-500' : 'border-green-500'); ?> rounded mb-4 bg-white shadow-sm">
                        <div class="p-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- Inquiry Info -->
                                <div class="md:col-span-2">
                                    <div class="flex flex-wrap items-center gap-2 mb-2">
                                        <h4 class="text-lg font-bold"><?php echo htmlspecialchars($inquiry['name']); ?></h4>
                                        <span class="status-badge <?php echo $statusClass; ?>"><?php echo ucfirst($inquiry['status']); ?></span>
                                    </div>
                                    <div class="mb-3 text-gray-600">
                                        <p class="flex items-center mb-1">
                                            <i class="fa fa-envelope mr-2 w-5"></i> <?php echo htmlspecialchars($inquiry['email']); ?>
                                        </p>
                                        <?php if(!empty($inquiry['phone'])): ?>
                                            <p class="flex items-center mb-1">
                                                <i class="fa fa-phone mr-2 w-5"></i> <?php echo htmlspecialchars($inquiry['phone']); ?>
                                            </p>
                                        <?php endif; ?>
                                        <p class="flex items-center">
                                            <i class="fa fa-home mr-2 w-5"></i>
                                            <a href="../propertydetail.php?pid=<?php echo $inquiry['property_id']; ?>" class="text-accent hover:underline" target="_blank"><?php echo htmlspecialchars($inquiry['property_title']); ?></a>
                                        </p>
                                    </div>
                                    <div class="bg-gray-50 border border-gray-200 rounded p-3 mb-3" style="white-space: pre-line;">
                                        <?php echo nl2br(htmlspecialchars($inquiry['message'])); ?>
                                    </div>
                                    <p class="text-sm text-gray-500">
                                        Submitted: <?php echo date('F j, Y g:i A', strtotime($inquiry['created_at'])); ?>
                                    </p>
                                </div>
                                <!-- Actions -->
                                <div class="md:col-span-1 flex flex-col gap-3 justify-start md:items-end">
                                    <div class="relative">
                                        <button class="bg-accent text-white px-3 py-1 rounded hover:bg-primary" data-bs-toggle="dropdown">Update Status</button>
                                        <div class="dropdown-menu hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10">
                                            <a href="inquiries.php?id=<?php echo $inquiry['id']; ?>&status=new<?php echo isset($_GET['page']) ? '&page=' . $_GET['page'] : ''; ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">New</a>
                                            <a href="inquiries.php?id=<?php echo $inquiry['id']; ?>&status=contacted<?php echo isset($_GET['page']) ? '&page=' . $_GET['page'] : ''; ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Contacted</a>
                                            <a href="inquiries.php?id=<?php echo $inquiry['id']; ?>&status=closed<?php echo isset($_GET['page']) ? '&page=' . $_GET['page'] : ''; ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Closed</a>
                                        </div>
                                    </div>
                                    <div class="flex gap-2 mt-3">
                                        <a href="mailto:<?php echo $inquiry['email']; ?>" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600"><i class="fa fa-envelope mr-1"></i> Reply</a>
                                        <button data-bs-toggle="modal" data-bs-target="#delete_inquiry_<?php echo $inquiry['id']; ?>" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"><i class="fa fa-trash mr-1"></i> Delete</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Delete Modal -->
                        <div class="modal hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center" id="delete_inquiry_<?php echo $inquiry['id']; ?>">
                            <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
                                <div class="flex justify-between items-center mb-4">
                                    <h5 class="text-lg font-semibold text-primary">Confirm Delete</h5>
                                    <button data-bs-dismiss="modal" class="text-gray-500 hover:text-gray-700"><i class="fa fa-times"></i></button>
                                </div>
                                <div class="mb-4">
                                    <p>Are you sure you want to delete this inquiry?</p>
                                    <p class="font-semibold"><?php echo htmlspecialchars($inquiry['name']); ?></p>
                                    <p class="text-red-600">This action cannot be undone!</p>
                                </div>
                                <div class="flex justify-end space-x-2">
                                    <button data-bs-dismiss="modal" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Cancel</button>
                                    <a href="inquiries.php?del=<?php echo $inquiry['id']; ?><?php echo isset($_GET['page']) ? '&page=' . $_GET['page'] : ''; ?>" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Delete</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                    }
                } else {
                ?>
                    <div class="bg-blue-50 text-blue-700 p-4 rounded">
                        <i class="fa fa-info-circle mr-2"></i> No inquiries found.
                    </div>
                <?php
                }
                ?>

                <!-- Pagination -->
                <?php if($total_pages > 1) { ?>
                    <div class="mt-6 flex justify-center">
                        <nav>
                            <ul class="flex space-x-2">
                                <?php if($page > 1) { ?>
                                    <li>
                                        <a href="?page=<?php echo $page - 1; ?>" class="px-3 py-1 rounded-md bg-gray-200 text-gray-700 hover:bg-gray-300">Previous</a>
                                    </li>
                                <?php } ?>
                                <?php
                                $start_page = max(1, min($page - 2, $total_pages - 4));
                                $end_page = min($total_pages, max($page + 2, 5));
                                for($i = $start_page; $i <= $end_page; $i++) {
                                ?>
                                    <li>
                                        <a href="?page=<?php echo $i; ?>" class="px-3 py-1 rounded-md <?php echo ($i == $page) ? 'bg-accent text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php } ?>
                                <?php if($page < $total_pages) { ?>
                                    <li>
                                        <a href="?page=<?php echo $page + 1; ?>" class="px-3 py-1 rounded-md bg-gray-200 text-gray-700 hover:bg-gray-300">Next</a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </nav>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script>
        $(document).ready(function() {
            // Search functionality
            $("#searchInput").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $(".inquiry-card").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
            // Modal handling
            $('[data-bs-toggle="modal"]').on('click', function() {
                const target = $(this).data('bs-target');
                $(target).removeClass('hidden');
            });
            $('[data-bs-dismiss="modal"]').on('click', function() {
                $(this).closest('.modal').addClass('hidden');
            });
            // Dropdown handling
            $('[data-bs-toggle="dropdown"]').on('click', function() {
                const dropdown = $(this).next('.dropdown-menu');
                dropdown.toggleClass('hidden');
            });
        });
    </script>
</body>
</html>
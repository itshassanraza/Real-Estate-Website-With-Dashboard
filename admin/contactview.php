<?php
session_start();
require("config.php");

if(!isset($_SESSION['auser'])) {
    header("location:index.php");
}

// Pagination settings
$limit = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Sorting settings
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$order_by = "created_at DESC";
if($sort == 'oldest') {
    $order_by = "created_at ASC";
} elseif($sort == 'name_asc') {
    $order_by = "name ASC";
} elseif($sort == 'name_desc') {
    $order_by = "name DESC";
} elseif($sort == 'unread') {
    $order_by = "status = 'New' DESC, created_at DESC";
}

// Status filter
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$status_clause = '';
if($status_filter) {
    $status_clause = "WHERE status = '$status_filter'";
}

// Get total records for pagination
$total_query = mysqli_query($con, "SELECT COUNT(*) as total FROM contact $status_clause");
$total_data = mysqli_fetch_assoc($total_query);
$total_records = $total_data['total'];
$total_pages = ceil($total_records / $limit);

// Get contact records with pagination and sorting
$query = mysqli_query($con, "SELECT * FROM contact $status_clause ORDER BY $order_by LIMIT $offset, $limit");

// Handle status updates
if(isset($_GET['action']) && $_GET['action'] == 'status' && isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = mysqli_real_escape_string($con, $_GET['status']);
    $valid_statuses = ['New', 'Read', 'Replied', 'Closed'];
    if(in_array($status, $valid_statuses)) {
        mysqli_query($con, "UPDATE contact SET status = '$status' WHERE id = $id");
        header("Location: contactview.php?msg=Status updated successfully!");
        exit();
    }
}

// Handle message deletion
if(isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($con, "DELETE FROM contact WHERE id = $id");
    header("Location: contactview.php?msg=Message deleted successfully!");
    exit();
}

// Helper function to make URL with parameters
function make_url($new_parameters = array()) {
    $params = $_GET;
    foreach($new_parameters as $key => $value) {
        $params[$key] = $value;
    }
    return '?' . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>LM HOMES | Contact Inquiries</title>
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
            background-color: #007bff;
            color: white;
        }
        .status-read {
            background-color: #6c757d;
            color: white;
        }
        .status-replied {
            background-color: #28a745;
            color: white;
        }
        .status-closed {
            background-color: #dc3545;
            color: white;
        }
        .message-preview {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 250px;
        }
        .avatar-circle {
            width: 40px;
            height: 40px;
            background-color: #1750A8;
            color: white;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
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
                <h3 class="text-2xl font-bold text-primary">Contact Inquiries</h3>
                <nav class="text-sm text-gray-600">
                    <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / <span>Contact Inquiries</span>
                </nav>
            </div>

            <!-- Messages -->
            <?php if(isset($_GET['msg'])) { ?>
                <div class="bg-green-100 text-green-700 p-4 rounded-md mb-6 flex justify-between items-center">
                    <span><strong>Success!</strong> <?php echo $_GET['msg']; ?></span>
                    <button class="text-green-700" onclick="this.parentElement.remove()"><i class="fa fa-times"></i></button>
                </div>
            <?php } ?>

            <!-- Filters -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h4 class="text-xl font-semibold text-primary mb-4">Filters & Sorting</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Sort By</label>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <a href="<?php echo make_url(['sort' => 'newest', 'page' => 1]); ?>" class="px-3 py-1 rounded-md <?php echo ($sort == 'newest') ? 'bg-accent text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">Newest</a>
                            <a href="<?php echo make_url(['sort' => 'oldest', 'page' => 1]); ?>" class="px-3 py-1 rounded-md <?php echo ($sort == 'oldest') ? 'bg-accent text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">Oldest</a>
                            <a href="<?php echo make_url(['sort' => 'unread', 'page' => 1]); ?>" class="px-3 py-1 rounded-md <?php echo ($sort == 'unread') ? 'bg-accent text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">Unread First</a>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status Filter</label>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <a href="<?php echo make_url(['status' => '', 'page' => 1]); ?>" class="px-3 py-1 rounded-md <?php echo ($status_filter == '') ? 'bg-accent text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">All</a>
                            <a href="<?php echo make_url(['status' => 'New', 'page' => 1]); ?>" class="px-3 py-1 rounded-md <?php echo ($status_filter == 'New') ? 'bg-accent text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">New</a>
                            <a href="<?php echo make_url(['status' => 'Read', 'page' => 1]); ?>" class="px-3 py-1 rounded-md <?php echo ($status_filter == 'Read') ? 'bg-accent text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">Read</a>
                            <a href="<?php echo make_url(['status' => 'Replied', 'page' => 1]); ?>" class="px-3 py-1 rounded-md <?php echo ($status_filter == 'Replied') ? 'bg-accent text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">Replied</a>
                            <a href="<?php echo make_url(['status' => 'Closed', 'page' => 1]); ?>" class="px-3 py-1 rounded-md <?php echo ($status_filter == 'Closed') ? 'bg-accent text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">Closed</a>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="mt-2">
                            <span class="text-gray-600">Showing <?php echo min($offset + 1, $total_records); ?>-<?php echo min($offset + $limit, $total_records); ?> of <?php echo $total_records; ?> messages</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Inquiries List -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h4 class="text-xl font-semibold text-primary mb-4">Contact Inquiries</h4>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-secondary text-gray-600 text-left">
                                <th class="p-3">#</th>
                                <th class="p-3">Name</th>
                                <th class="p-3">Subject</th>
                                <th class="p-3">Message</th>
                                <th class="p-3">Contact Info</th>
                                <th class="p-3">Date</th>
                                <th class="p-3">Status</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if(mysqli_num_rows($query) > 0) {
                                $rowNumber = $offset + 1;
                                while($row = mysqli_fetch_array($query)) {
                                    $statusClass = '';
                                    switch($row['status']) {
                                        case 'New': $statusClass = 'status-new'; break;
                                        case 'Read': $statusClass = 'status-read'; break;
                                        case 'Replied': $statusClass = 'status-replied'; break;
                                        case 'Closed': $statusClass = 'status-closed'; break;
                                    }
                                    $name_parts = explode(' ', $row['name']);
                                    $initials = '';
                                    foreach($name_parts as $part) {
                                        $initials .= strtoupper(substr($part, 0, 1));
                                    }
                                    $initials = substr($initials, 0, 2);
                            ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3"><?php echo $rowNumber++; ?></td>
                                    <td class="p-3">
                                        <div class="flex items-center">
                                            <div class="avatar-circle mr-2"><?php echo $initials; ?></div>
                                            <div><?php echo htmlspecialchars($row['name']); ?></div>
                                        </div>
                                    </td>
                                    <td class="p-3"><?php echo htmlspecialchars($row['subject']); ?></td>
                                    <td class="p-3 message-preview"><?php echo htmlspecialchars($row['message']); ?></td>
                                    <td class="p-3">
                                        <div><i class="fa fa-envelope mr-1"></i> <?php echo htmlspecialchars($row['email']); ?></div>
                                        <div><i class="fa fa-phone mr-1"></i> <?php echo htmlspecialchars($row['phone']); ?></div>
                                    </td>
                                    <td class="p-3"><?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?></td>
                                    <td class="p-3"><span class="status-badge <?php echo $statusClass; ?>"><?php echo $row['status']; ?></span></td>
                                    <td class="p-3 text-right flex justify-end space-x-2">
                                        <button class="view-message bg-accent text-white px-3 py-1 rounded hover:bg-primary" data-bs-toggle="modal" data-bs-target="#view_message_<?php echo $row['id']; ?>">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                        <div class="relative">
                                            <button class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600" data-bs-toggle="dropdown">
                                                Status
                                            </button>
                                            <div class="dropdown-menu hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10">
                                                <a href="?action=status&id=<?php echo $row['id']; ?>&status=New<?php echo isset($_GET['page']) ? '&page=' . $_GET['page'] : ''; ?><?php echo isset($_GET['sort']) ? '&sort=' . $_GET['sort'] : ''; ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">New</a>
                                                <a href="?action=status&id=<?php echo $row['id']; ?>&status=Read<?php echo isset($_GET['page']) ? '&page=' . $_GET['page'] : ''; ?><?php echo isset($_GET['sort']) ? '&sort=' . $_GET['sort'] : ''; ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Read</a>
                                                <a href="?action=status&id=<?php echo $row['id']; ?>&status=Replied<?php echo isset($_GET['page']) ? '&page=' . $_GET['page'] : ''; ?><?php echo isset($_GET['sort']) ? '&sort=' . $_GET['sort'] : ''; ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Replied</a>
                                                <a href="?action=status&id=<?php echo $row['id']; ?>&status=Closed<?php echo isset($_GET['page']) ? '&page=' . $_GET['page'] : ''; ?><?php echo isset($_GET['sort']) ? '&sort=' . $_GET['sort'] : ''; ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Closed</a>
                                            </div>
                                        </div>
                                        <button data-bs-toggle="modal" data-bs-target="#delete_contact_<?php echo $row['id']; ?>" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"><i class="fa fa-trash-o"></i></button>
                                        <!-- View Modal -->
                                        <div class="modal hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center" id="view_message_<?php echo $row['id']; ?>">
                                            <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-2xl">
                                                <div class="flex justify-between items-center mb-4">
                                                    <h5 class="text-lg font-semibold text-primary">Contact Message Details</h5>
                                                    <button data-bs-dismiss="modal" class="text-gray-500 hover:text-gray-700"><i class="fa fa-times"></i></button>
                                                </div>
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-700">Name:</label>
                                                        <div class="font-semibold"><?php echo htmlspecialchars($row['name']); ?></div>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-700">Date:</label>
                                                        <div><?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?></div>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-700">Email:</label>
                                                        <div><?php echo htmlspecialchars($row['email']); ?></div>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-700">Phone:</label>
                                                        <div><?php echo htmlspecialchars($row['phone']); ?></div>
                                                    </div>
                                                </div>
                                                <div class="mb-4">
                                                    <label class="text-sm font-medium text-gray-700">Subject:</label>
                                                    <div class="font-semibold"><?php echo htmlspecialchars($row['subject']); ?></div>
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-gray-700">Message:</label>
                                                    <div class="p-3 bg-gray-100 rounded max-h-64 overflow-y-auto" style="white-space: pre-line;"><?php echo htmlspecialchars($row['message']); ?></div>
                                                </div>
                                                <div class="mt-4 flex justify-between">
                                                    <form id="status_form_<?php echo $row['id']; ?>" method="get" action="">
                                                        <input type="hidden" name="action" value="status">
                                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                        <input type="hidden" name="page" value="<?php echo $page; ?>">
                                                        <input type="hidden" name="sort" value="<?php echo $sort; ?>">
                                                        <?php if($status_filter): ?>
                                                        <input type="hidden" name="status_filter" value="<?php echo $status_filter; ?>">
                                                        <?php endif; ?>
                                                        <div class="flex items-center space-x-2">
                                                            <label class="text-sm font-medium text-gray-700">Change Status:</label>
                                                            <select name="status" class="border border-gray-300 rounded-md p-1 focus:ring-accent focus:border-accent" onchange="document.getElementById('status_form_<?php echo $row['id']; ?>').submit();">
                                                                <option value="" disabled selected>Select Status</option>
                                                                <option value="New">New</option>
                                                                <option value="Read">Read</option>
                                                                <option value="Replied">Replied</option>
                                                                <option value="Closed">Closed</option>
                                                            </select>
                                                        </div>
                                                    </form>
                                                    <div class="flex space-x-2">
                                                        <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>?subject=Re: <?php echo htmlspecialchars($row['subject']); ?>" class="bg-accent text-white px-4 py-2 rounded hover:bg-primary">Reply via Email</a>
                                                        <button data-bs-dismiss="modal" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Delete Modal -->
                                        <div class="modal hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center" id="delete_contact_<?php echo $row['id']; ?>">
                                            <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
                                                <div class="flex justify-between items-center mb-4">
                                                    <h5 class="text-lg font-semibold text-primary">Confirm Delete</h5>
                                                    <button data-bs-dismiss="modal" class="text-gray-500 hover:text-gray-700"><i class="fa fa-times"></i></button>
                                                </div>
                                                <div class="mb-4">
                                                    <p>Are you sure you want to delete this message?</p>
                                                    <p class="font-semibold"><?php echo htmlspecialchars($row['name']); ?></p>
                                                    <p class="text-red-600">This action cannot be undone!</p>
                                                </divKILL
                                                <div class="flex justify-end space-x-2">
                                                    <button data-bs-dismiss="modal" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Cancel</button>
                                                    <a href="?action=delete&id=<?php echo $row['id']; ?><?php echo isset($_GET['page']) ? '&page=' . $_GET['page'] : ''; ?><?php echo isset($_GET['sort']) ? '&sort=' . $_GET['sort'] : ''; ?>" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Delete</a>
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
                                    <td colspan="8" class="p-3 text-center text-gray-500">No contact inquiries found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if($total_pages > 1) { ?>
                    <div class="mt-6 flex justify-center">
                        <nav>
                            <ul class="flex space-x-2">
                                <?php if($page > 1) { ?>
                                    <li>
                                        <a href="<?php echo make_url(['page' => $page - 1]); ?>" class="px-3 py-1 rounded-md bg-gray-200 text-gray-700 hover:bg-gray-300">Previous</a>
                                    </li>
                                <?php } ?>
                                <?php
                                $start_page = max(1, min($page - 2, $total_pages - 4));
                                $end_page = min($total_pages, max($page + 2, 5));
                                for($i = $start_page; $i <= $end_page; $i++) {
                                ?>
                                    <li>
                                        <a href="<?php echo make_url(['page' => $i]); ?>" class="px-3 py-1 rounded-md <?php echo ($i == $page) ? 'bg-accent text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php } ?>
                                <?php if($page < $total_pages) { ?>
                                    <li>
                                        <a href="<?php echo make_url(['page' => $page + 1]); ?>" class="px-3 py-1 rounded-md bg-gray-200 text-gray-700 hover:bg-gray-300">Next</a>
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
            // Modal handling
            $('[data-bs-toggle="modal"]').on('click', function() {
                const target = $(this).data('bs-target');
                $(target).removeClass('hidden');
            });
            $('[data-bs-dismiss="modal"]').on('click', function() {
                $(this).closest('.modal').addClass('hidden');
            });
            // Status update on view
            $('.view-message').on('click', function() {
                var id = $(this).data('id');
                var statusBadge = $(this).closest('tr').find('.status-badge');
                if(statusBadge.text() === 'New') {
                    $.get('contactview.php', {
                        action: 'status',
                        id: id,
                        status: 'Read'
                    }).done(function() {
                        statusBadge.removeClass('status-new').addClass('status-read').text('Read');
                    });
                }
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
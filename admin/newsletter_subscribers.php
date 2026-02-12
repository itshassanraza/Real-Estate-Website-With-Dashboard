<?php
session_start();
require("config.php");

if (!isset($_SESSION['auser'])) {
    header("location:index.php");
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($con, "DELETE FROM newsletters WHERE id='$id'");
    $msg = "Subscriber deleted successfully";
}

// Handle bulk delete
if (isset($_POST['bulk_delete'])) {
    $ids = isset($_POST['selected_ids']) ? $_POST['selected_ids'] : [];
    if (!empty($ids)) {
        $ids_str = implode(',', array_map('intval', $ids));
        mysqli_query($con, "DELETE FROM newsletters WHERE id IN ($ids_str)");
        $msg = "Selected subscribers deleted successfully";
    } else {
        $error = "No subscribers selected for deletion";
    }
}

// Handle save campaign
if (isset($_POST['save_campaign'])) {
    $name = mysqli_real_escape_string($con, $_POST['campaign_name']);
    $ids = isset($_POST['selected_ids']) ? $_POST['selected_ids'] : [];
    if (empty($name)) {
        $error = "Campaign name is required";
    } elseif (empty($ids)) {
        $error = "No subscribers selected for campaign";
    } else {
        $email_ids_json = json_encode(array_map('intval', $ids));
        mysqli_query($con, "INSERT INTO campaigns (name, email_ids) VALUES ('$name', '$email_ids_json')");
        $msg = "Campaign '$name' saved successfully";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>LM HOMES | Newsletter Subscribers</title>
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.tailwindcss.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A',
                        secondary: '#F3F4F6',
                        accent: '#3B82F6',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        .toast {
            transition: opacity 0.5s ease;
        }
        .dropdown {
            transition: opacity 0.2s ease;
        }
    </style>
</head>
<body class="bg-gray-100">
    <?php include("header.php"); ?>

    <div class="ml-0 md:ml-64 p-6">
        <div class="container mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-primary">Newsletter Subscribers</h3>
                    <nav class="text-sm text-gray-600">
                        <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / Newsletter Subscribers
                    </nav>
                </div>
                <a href="send_mail.php" id="send-mail-btn" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition flex items-center">
                    <i class="fa fa-envelope mr-2"></i> Send Mail
                </a>
            </div>

            <?php if(isset($msg)): ?>
                <div class="toast bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p><?php echo $msg; ?></p>
                </div>
            <?php endif; ?>
            <?php if(isset($error)): ?>
                <div class="toast bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    <p><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-lg shadow-md p-6">
                <form id="subscribers-form" method="post">
                    <div class="flex flex-col sm:flex-row gap-4 mb-4">
                        <input type="text" id="search" class="w-full sm:w-64 border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" placeholder="Search by email...">
                        <input type="date" id="date-from" class="w-full sm:w-40 border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" placeholder="From Date">
                        <input type="date" id="date-to" class="w-full sm:w-40 border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" placeholder="To Date">
                        <button type="button" id="select-all" class="bg-accent text-white px-4 py-2 rounded-lg hover:bg-primary transition">Select All</button>
                        <button type="button" id="deselect-all" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">Deselect All</button>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4 mb-4">
                        <button type="submit" name="bulk_delete" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">Delete Selected</button>
                        <div class="flex gap-2">
                            <input type="text" name="campaign_name" id="campaign-name" class="border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" placeholder="Campaign Name">
                            <button type="submit" name="save_campaign" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition">Save Campaign</button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table id="subscribers-table" class="w-full">
                            <thead>
                                <tr class="bg-gray-50 text-left text-sm font-semibold text-gray-600">
                                    <th class="p-3"><input type="checkbox" id="select-all-checkbox"></th>
                                    <th class="p-3">#</th>
                                    <th class="p-3">Email</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3">Subscription Date</th>
                                    <th class="p-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($con, "SELECT * FROM newsletters ORDER BY created_at DESC");
                                $count = 1;
                                while ($row = mysqli_fetch_array($query)):
                                ?>
                                    <tr class="border-b">
                                        <td class="p-3"><input type="checkbox" name="selected_ids[]" value="<?php echo $row['id']; ?>" class="select-email" checked></td>
                                        <td class="p-3"><?php echo $count; ?></td>
                                        <td class="p-3"><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td class="p-3"><?php echo ucfirst($row['status']); ?></td>
                                        <td class="p-3"><?php echo date('d-m-Y H:i', strtotime($row['created_at'])); ?></td>
                                        <td class="p-3">
                                            <div class="relative">
                                                <button class="text-gray-500 hover:text-primary focus:outline-none" onclick="toggleDropdown(<?php echo $row['id']; ?>)">
                                                    <i class="fa fa-ellipsis-v"></i>
                                                </button>
                                                <div id="dropdown-<?php echo $row['id']; ?>" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10 dropdown">
                                                    <a href="#" onclick="confirmDelete(<?php echo $row['id']; ?>)" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100"><i class="fa fa-trash mr-2"></i>Delete</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php
                                    $count++;
                                endwhile;
                                ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="delete-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <h3 class="text-lg font-semibold mb-4">Confirm Deletion</h3>
            <p class="text-gray-600 mb-6">Are you sure you want to delete this subscriber? This action cannot be undone.</p>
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
    <script>
        $(document).ready(function() {
            const table = $('#subscribers-table').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'csv',
                        text: '<i class="fa fa-download mr-2"></i>Export CSV',
                        className: 'bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition'
                    }
                ],
                pageLength: 10,
                order: [[4, 'desc']], // Default sort by Subscription Date (newest first)
                columnDefs: [
                    { orderable: false, targets: 0 }, // Disable sorting on checkbox column
                    { orderable: false, targets: 5 }  // Disable sorting on actions column
                ],
                language: {
                    search: "",
                    searchPlaceholder: "Search emails..."
                }
            });

            // Search with debounce
            let searchTimeout;
            $('#search').on('keyup', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    table.search(this.value).draw();
                }, 300);
            });

            // Date filter
            $('#date-from, #date-to').on('change', function() {
                const from = $('#date-from').val();
                const to = $('#date-to').val();
                $.fn.dataTable.ext.search.push(
                    function(settings, data, dataIndex) {
                        const date = new Date(data[4].split(' ')[0].split('-').reverse().join('-'));
                        const fromDate = from ? new Date(from) : null;
                        const toDate = to ? new Date(to) : null;
                        if (
                            (fromDate && toDate && date >= fromDate && date <= toDate) ||
                            (fromDate && !toDate && date >= fromDate) ||
                            (!fromDate && toDate && date <= toDate) ||
                            (!fromDate && !toDate)
                        ) {
                            return true;
                        }
                        return false;
                    }
                );
                table.draw();
                $.fn.dataTable.ext.search.pop();
            });

            // Select all checkbox
            $('#select-all-checkbox').on('change', function() {
                $('.select-email').prop('checked', this.checked).trigger('change');
            });

            // Select all button
            $('#select-all').on('click', function() {
                $('.select-email').prop('checked', true).trigger('change');
                $('#select-all-checkbox').prop('checked', true);
            });

            // Deselect all button
            $('#deselect-all').on('click', function() {
                $('.select-email').prop('checked', false).trigger('change');
                $('#select-all-checkbox').prop('checked', false);
            });

            // Update send mail button href with selected IDs
            $('.select-email').on('change', function() {
                const selectedIds = $('.select-email:checked').map(function() {
                    return this.value;
                }).get();
                $('#send-mail-btn').attr('href', 'send_mail.php?ids=' + selectedIds.join(','));
            }).trigger('change');

            // Delete confirmation
            window.confirmDelete = function(id) {
                $('#delete-modal').removeClass('hidden');
                $('#delete-link').attr('href', `newsletter_subscribers.php?delete=${id}`);
            };

            window.closeModal = function() {
                $('#delete-modal').addClass('hidden');
            };

            window.toggleDropdown = function(id) {
                $(`#dropdown-${id}`).toggleClass('hidden');
            };

            $(document).click(function(e) {
                if (!$(e.target).closest('.relative').length) {
                    $('.dropdown').addClass('hidden');
                }
            });

            // Auto-hide toast
            setTimeout(() => {
                $('.toast').fadeOut();
            }, 3000);
        });
    </script>
</body>
</html>
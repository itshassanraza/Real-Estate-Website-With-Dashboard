<?php
session_start();
require("config.php");
if (!isset($_SESSION['auser'])) {
    header("location:index.php");
}

// Handle form submission for homepage content
if (isset($_POST['update_section'])) {
    $section = $_POST['section'];
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $subtitle = mysqli_real_escape_string($con, $_POST['subtitle']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $button_text = mysqli_real_escape_string($con, $_POST['button_text'] ?? '');
    $button_link = mysqli_real_escape_string($con, $_POST['button_link'] ?? '');
    
    $image = '';
    if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != '') {
        $image = time() . '_' . $_FILES['image']['name'];
        $temp_name = $_FILES['image']['tmp_name'];
        $target_dir = "../Uploads/homepage/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($image);
        move_uploaded_file($temp_name, $target_file);
        
        mysqli_query($con, "UPDATE homepage_content SET title='$title', subtitle='$subtitle', 
                            description='$description', button_text='$button_text', 
                            button_link='$button_link', image='$image' 
                            WHERE section_name='$section'");
    } else {
        mysqli_query($con, "UPDATE homepage_content SET title='$title', subtitle='$subtitle', 
                            description='$description', button_text='$button_text', 
                            button_link='$button_link' 
                            WHERE section_name='$section'");
    }
    
    $msg = "Content updated successfully";
}

// Handle video upload
if (isset($_POST['update_video'])) {
    if (isset($_FILES['video_file']['name']) && $_FILES['video_file']['name'] != '') {
        $video = time() . '_' . $_FILES['video_file']['name'];
        $temp_name = $_FILES['video_file']['tmp_name'];
        $target_dir = "../Uploads/videos/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($video);
        $videoFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if($videoFileType != "mp4" && $videoFileType != "avi" && $videoFileType != "mov" && $videoFileType != "webm") {
            $error = "Only MP4, AVI, MOV & WEBM video files are allowed.";
        } else if ($_FILES['video_file']['size'] > 10000000) {
            $error = "Video file size must be less than 10MB.";
        } else {
            if (move_uploaded_file($temp_name, $target_file)) {
                mysqli_query($con, "UPDATE homepage_content SET button_link='$video' WHERE section_name='video'");
                $msg = "Video uploaded successfully!";
            } else {
                $error = "Error uploading video. Please try again.";
            }
        }
    }
}

// Handle feature updates
if (isset($_POST['update_feature'])) {
    $feature_id = $_POST['feature_id'];
    $section_name = $_POST['section_name'];
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $icon = mysqli_real_escape_string($con, $_POST['icon']);
    
    mysqli_query($con, "UPDATE homepage_features SET 
                        title='$title', description='$description', icon='$icon' 
                        WHERE id='$feature_id'");
    
    $msg = "Feature updated successfully";
}

// Handle milestone image updates
if (isset($_POST['update_milestone_image'])) {
    $image_id = $_POST['image_id'];
    $title = mysqli_real_escape_string($con, $_POST['title']);
    
    if (isset($_FILES['milestone_image']['name']) && $_FILES['milestone_image']['name'] != '') {
        $image = time() . '_' . $_FILES['milestone_image']['name'];
        $temp_name = $_FILES['milestone_image']['tmp_name'];
        $target_dir = "../Uploads/milestone/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($image);
        if (move_uploaded_file($temp_name, $target_file)) {
            mysqli_query($con, "UPDATE milestone_images SET image='$image', title='$title' 
                                WHERE id='$image_id'");
            $msg = "Milestone image updated successfully";
        } else {
            $error = "Error uploading image. Please try again.";
        }
    } else {
        mysqli_query($con, "UPDATE milestone_images SET title='$title' WHERE id='$image_id'");
        $msg = "Milestone title updated successfully";
    }
}

// Handle milestone image sorting
if (isset($_POST['sort_milestone_images'])) {
    $order = json_decode($_POST['order'], true);
    foreach ($order as $index => $image_id) {
        mysqli_query($con, "UPDATE milestone_images SET sort_order='$index' WHERE id='$image_id'");
    }
    $msg = "Milestone images sorted successfully";
}

// Get data
$homepage_sections = [];
$query = mysqli_query($con, "SELECT * FROM homepage_content");
while ($row = mysqli_fetch_assoc($query)) {
    $homepage_sections[$row['section_name']] = $row;
}

$section_features = [];
$query = mysqli_query($con, "SELECT * FROM homepage_features ORDER BY section_name, sort_order");
while ($row = mysqli_fetch_assoc($query)) {
    $section_features[$row['section_name']][] = $row;
}

$milestoneImages = [];
$milestone_query = mysqli_query($con, "SELECT * FROM milestone_images ORDER BY sort_order");
if ($milestone_query && mysqli_num_rows($milestone_query) > 0) {
    while ($row = mysqli_fetch_assoc($milestone_query)) {
        $milestoneImages[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homelixt - Homepage Content Management</title>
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
    
    <!-- SortableJS -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    
    <style>
        .tab-active {
            background-color: #1E3A8A;
            color: white;
        }
        .tab-inactive:hover {
            background-color: #F3F4F6;
        }
        .image-preview {
            max-width: 200px;
            border-radius: 8px;
            margin-top: 10px;
        }
        .sortable-ghost {
            opacity: 0.4;
            background: #e5e7eb;
        }
        .alert {
            transition: opacity 0.3s ease;
        }
        .video-progress {
            transition: width 0.3s ease;
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Header and Sidebar -->
    <?php include("header.php"); ?>
    
    <!-- Main Content -->
    <div class="ml-0 md:ml-64 p-6">
        <div class="container mx-auto">
            <div class="mb-6">
                <h3 class="text-2xl font-bold text-primary">Homepage Content Management</h3>
                <nav class="text-sm text-gray-600">
                    <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / Homepage Content
                </nav>
            </div>
            
            <?php if(isset($msg)): ?>
                <div class="alert bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p><?php echo $msg; ?></p>
                </div>
            <?php endif; ?>
            <?php if(isset($error)): ?>
                <div class="alert bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    <p><?php echo $error; ?></p>
                </div>
            <?php endif; ?>
            
            <div class="bg-white rounded-lg shadow-md">
                <!-- Tabs -->
                <div class="border-b">
                    <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500">
                        <?php
                        $tabs = ['hero' => 'Hero Section', 'video' => 'Video Background', 'featured' => 'Featured Properties',
                                'milestone' => 'Milestone Section', 'why_choose_us' => 'Why Choose Us', 'how_it_works' => 'How It Works',
                                'agents' => 'Featured Agents', 'cta' => 'Call to Action', 'newsletter' => 'Newsletter'];
                        foreach ($tabs as $id => $label): ?>
                            <li class="mr-2">
                                <a href="#<?php echo $id; ?>" class="tab-link inline-block p-4 rounded-t-lg <?php echo $id === 'hero' ? 'tab-active' : 'tab-inactive'; ?>" data-tab="<?php echo $id; ?>">
                                    <?php echo $label; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="p-6">
                    <?php foreach ($tabs as $id => $label): ?>
                        <div class="tab-content <?php echo $id !== 'hero' ? 'hidden' : ''; ?>" id="<?php echo $id; ?>">
                            <?php if ($id === 'video'): ?>
                                <!-- Video Section -->
                                <form method="post" enctype="multipart/form-data" class="space-y-6" id="video-form">
                                    <div class="bg-secondary p-6 rounded-lg">
                                        <h4 class="text-xl font-semibold text-primary mb-4">Video Background</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Video File</label>
                                                <input type="file" name="video_file" accept="video/mp4,video/webm,video/avi,video/mov" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-blue-900">
                                                <p class="mt-1 text-sm text-gray-500">Accepted formats: MP4, WEBM, AVI, MOV (max 10MB)</p>
                                                <div class="video-progress hidden mt-2 h-2 bg-gray-200 rounded-full">
                                                    <div class="h-full bg-primary rounded-full" style="width: 0%"></div>
                                                </div>
                                            </div>
                                            <?php if(isset($homepage_sections['video']['button_link']) && $homepage_sections['video']['button_link']): ?>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Current Video</label>
                                                    <video controls class="w-full rounded-lg shadow-sm" style="max-height: 200px;">
                                                        <source src="../Uploads/videos/<?php echo $homepage_sections['video']['button_link']; ?>" type="video/mp4">
                                                    </video>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <button type="submit" name="update_video" class="mt-6 bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-900 transition">Update Video</button>
                                    </div>
                                </form>
                            <?php elseif ($id === 'milestone'): ?>
                                <!-- Milestone Section -->
                                <form method="post" enctype="multipart/form-data" class="space-y-6">
                                    <div class="bg-secondary p-6 rounded-lg">
                                        <h4 class="text-xl font-semibold text-primary mb-4">Milestone Content</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                                                <input type="text" name="title" value="<?php echo $homepage_sections['milestone']['title'] ?? ''; ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle</label>
                                                <input type="text" name="subtitle" value="<?php echo $homepage_sections['milestone']['subtitle'] ?? ''; ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary">
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                                <textarea name="description" rows="4" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary"><?php echo $homepage_sections['milestone']['description'] ?? ''; ?></textarea>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Experience Years</label>
                                                <input type="number" name="button_text" value="<?php echo $homepage_sections['milestone']['button_text'] ?? '10'; ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" min="0">
                                            </div>
                                        </div>
                                        <input type="hidden" name="section" value="milestone">
                                        <button type="submit" name="update_section" class="mt-6 bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-900 transition">Update Content</button>
                                    </div>
                                </form>
                                <div class="mt-8">
                                    <h4 class="text-xl font-semibold text-primary mb-4">Milestone Images</h4>
                                    <div id="milestone-images" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                                        <?php if (!empty($milestoneImages)): ?>
                                            <?php foreach ($milestoneImages as $image): ?>
                                                <div class="bg-secondary p-4 rounded-lg milestone-image" data-id="<?php echo $image['id']; ?>">
                                                    <form method="post" enctype="multipart/form-data" class="space-y-4">
                                                        <input type="hidden" name="image_id" value="<?php echo $image['id']; ?>">
                                                        <?php if (!empty($image['image'])): ?>
                                                            <img src="../Uploads/milestone/<?php echo $image['image']; ?>" alt="<?php echo $image['title']; ?>" class="w-full h-40 object-cover rounded-lg mb-2">
                                                        <?php else: ?>
                                                            <div class="w-full h-40 bg-gray-200 flex items-center justify-center rounded-lg mb-2">No Image</div>
                                                        <?php endif; ?>
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-1">Image Title</label>
                                                            <input type="text" name="title" value="<?php echo $image['title']; ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary">
                                                        </div>
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-1">Upload Image</label>
                                                            <input type="file" name="milestone_image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-blue-900">
                                                        </div>
                                                        <button type="submit" name="update_milestone_image" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition">Update</button>
                                                    </form>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div class="col-span-1 text-center py-4 text-gray-500">No milestone images found</div>
                                        <?php endif; ?>
                                    </div>
                                    <form method="post" id="sort-form" class="mt-4">
                                        <input type="hidden" name="order" id="sort-order">
                                        <input type="hidden" name="sort_milestone_images">
                                        <button type="submit" class="bg-accent text-white px-4 py-2 rounded-lg hover:bg-primary transition">Save Image Order</button>
                                    </form>
                                </div>
                            <?php elseif ($id === 'why_choose_us' || $id === 'how_it_works'): ?>
                                <!-- Why Choose Us / How It Works -->
                                <form method="post" enctype="multipart/form-data" class="space-y-6">
                                    <div class="bg-secondary p-6 rounded-lg">
                                        <h4 class="text-xl font-semibold text-primary mb-4"><?php echo $label; ?> Content</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                                                <input type="text" name="title" value="<?php echo $homepage_sections[$id]['title'] ?? ''; ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle</label>
                                                <input type="text" name="subtitle" value="<?php echo $homepage_sections[$id]['subtitle'] ?? ''; ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary">
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                                <textarea name="description" rows="4" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary"><?php echo $homepage_sections[$id]['description'] ?? ''; ?></textarea>
                                            </div>
                                        </div>
                                        <input type="hidden" name="section" value="<?php echo $id; ?>">
                                        <button type="submit" name="update_section" class="mt-6 bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-900 transition">Update Content</button>
                                    </div>
                                </form>
                                <div class="mt-8">
                                    <h4 class="text-xl font-semibold text-primary mb-4"><?php echo $id === 'why_choose_us' ? 'Features' : 'Steps'; ?></h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                        <?php if (!empty($section_features[$id])): ?>
                                            <?php foreach ($section_features[$id] as $feature): ?>
                                                <div class="bg-secondary p-6 rounded-lg">
                                                    <form method="post" class="space-y-4">
                                                        <input type="hidden" name="feature_id" value="<?php echo $feature['id']; ?>">
                                                        <input type="hidden" name="section_name" value="<?php echo $id; ?>">
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-1">Icon</label>
                                                            <div class="flex items-center border rounded-lg overflow-hidden">
                                                                <span class="p-3"><i class="<?php echo $feature['icon']; ?> text-xl text-primary"></i></span>
                                                                <input type="text" name="icon" value="<?php echo $feature['icon']; ?>" class="w-full border-none focus:ring-0" onkeyup="updateIconPreview(this)" placeholder="fas fa-home">
                                                            </div>
                                                            <p class="mt-1 text-sm text-gray-500">FontAwesome class (e.g., fas fa-home)</p>
                                                        </div>
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                                                            <input type="text" name="title" value="<?php echo $feature['title']; ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" required>
                                                        </div>
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                                            <textarea name="description" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary"><?php echo $feature['description']; ?></textarea>
                                                        </div>
                                                        <button type="submit" name="update_feature" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition">Update</button>
                                                    </form>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php elseif ($id === 'agents'): ?>
                                <!-- Agents Section -->
                                <form method="post" enctype="multipart/form-data" class="space-y-6">
                                    <div class="bg-secondary p-6 rounded-lg">
                                        <h4 class="text-xl font-semibold text-primary mb-4">Featured Agents Content</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                                                <input type="text" name="title" value="<?php echo $homepage_sections['agents']['title'] ?? ''; ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle</label>
                                                <input type="text" name="subtitle" value="<?php echo $homepage_sections['agents']['subtitle'] ?? ''; ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary">
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                                <textarea name="description" rows="4" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary"><?php echo $homepage_sections['agents']['description'] ?? ''; ?></textarea>
                                            </div>
                                        </div>
                                        <input type="hidden" name="section" value="agents">
                                        <button type="submit" name="update_section" class="mt-6 bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-900 transition">Update Content</button>
                                    </div>
                                </form>
                                <div class="mt-8 bg-blue-100 p-4 rounded-lg">
                                    <p class="text-blue-700">Agent profiles are managed from the <a href="userlist.php" class="text-accent hover:underline">Users/Agents</a> section. Agents with type "agent" will be displayed on the homepage.</p>
                                </div>
                            <?php else: ?>
                                <!-- Other Sections (hero, featured, cta, newsletter) -->
                                <form method="post" enctype="multipart/form-data" class="space-y-6">
                                    <div class="bg-secondary p-6 rounded-lg">
                                        <h4 class="text-xl font-semibold text-primary mb-4"><?php echo $label; ?></h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                                                <input type="text" name="title" value="<?php echo $homepage_sections[$id]['title'] ?? ''; ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle</label>
                                                <input type="text" name="subtitle" value="<?php echo $homepage_sections[$id]['subtitle'] ?? ''; ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary">
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                                <textarea name="description" rows="4" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary"><?php echo $homepage_sections[$id]['description'] ?? ''; ?></textarea>
                                            </div>
                                            <?php if ($id !== 'newsletter'): ?>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Button Text</label>
                                                    <input type="text" name="button_text" value="<?php echo $homepage_sections[$id]['button_text'] ?? ''; ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Button Link</label>
                                                    <input type="text" name="button_link" value="<?php echo $homepage_sections[$id]['button_link'] ?? ''; ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary">
                                                </div>
                                            <?php endif; ?>
                                            <?php if (in_array($id, ['hero', 'cta', 'newsletter'])): ?>
                                                <div class="md:col-span-2">
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Background Image</label>
                                                    <input type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-blue-900">
                                                    <?php if(isset($homepage_sections[$id]['image']) && $homepage_sections[$id]['image']): ?>
                                                        <img src="../Uploads/homepage/<?php echo $homepage_sections[$id]['image']; ?>" class="image-preview" alt="Preview">
                                                    <?php endif; ?>
                                                    <p class="mt-1 text-sm text-gray-500">Recommended size: <?php echo $id === 'hero' ? '1920x1080' : '1920x600'; ?> pixels</p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <input type="hidden" name="section" value="<?php echo $id; ?>">
                                        <button type="submit" name="update_section" class="mt-6 bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-900 transition">Update Content</button>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.tab-link').click(function(e) {
                e.preventDefault();
                $('.tab-link').removeClass('tab-active').addClass('tab-inactive');
                $(this).removeClass('tab-inactive').addClass('tab-active');
                $('.tab-content').addClass('hidden');
                $($(this).attr('href')).removeClass('hidden');
            });

            window.updateIconPreview = function(input) {
                const iconClass = input.value;
                const icon = input.parentNode.querySelector('i');
                if (icon) {
                    icon.className = 'text-xl text-primary ' + iconClass;
                }
            };

            $('#video-form').on('submit', function(e) {
                const fileInput = $('input[name="video_file"]')[0];
                if (fileInput.files.length > 0) {
                    $('.video-progress').removeClass('hidden');
                    let progress = 0;
                    const interval = setInterval(() => {
                        progress += 10;
                        $('.video-progress div').css('width', progress + '%');
                        if (progress >= 100) clearInterval(interval);
                    }, 200);
                }
            });

            new Sortable(document.getElementById('milestone-images'), {
                animation: 150,
                ghostClass: 'sortable-ghost',
                onEnd: function() {
                    const order = [];
                    $('#milestone-images .milestone-image').each(function() {
                        order.push($(this).data('id'));
                    });
                    $('#sort-order').val(JSON.stringify(order));
                }
            });

            $('form').on('submit', function(e) {
                if (!this.checkValidity()) {
                    e.preventDefault();
                    $(this).find(':invalid').first().focus();
                } else {
                    $(this).find('button[type="submit"]').addClass('opacity-50 cursor-not-allowed').html('<i class="fas fa-spinner fa-spin mr-2"></i>Saving...');
                }
            });
        });
    </script>
</body>
</html>
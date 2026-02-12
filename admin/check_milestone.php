<?php
include("../config.php");

// Create milestone table if it doesn't exist
$check_milestone_table = mysqli_query($con, "SHOW TABLES LIKE 'milestone_images'");
if (mysqli_num_rows($check_milestone_table) == 0) {
    // Create milestone_images table
    $create_milestone_table = "CREATE TABLE milestone_images (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255),
        image VARCHAR(255),
        sort_order INT(11) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    mysqli_query($con, $create_milestone_table);
    
    // Insert default records
    $insert_default = "INSERT INTO milestone_images (title, sort_order) VALUES 
        ('Main Property Image', 1),
        ('Interior Image', 2),
        ('Feature Image', 3)";
    mysqli_query($con, $insert_default);
}

// Check if milestone section exists in homepage_content table
$check_milestone = mysqli_query($con, "SELECT * FROM homepage_content WHERE section_name='milestone'");
if (mysqli_num_rows($check_milestone) == 0) {
    // Add milestone section
    $insert_milestone = "INSERT INTO homepage_content (section_name, title, description, button_text, subtitle) VALUES 
        ('milestone', 'Celebrate life\'s moments in your extraordinary home', 'We\'ve helped thousands of clients find their perfect home and create lasting memories in spaces they love.', '10', 'Our Achievement')";
    mysqli_query($con, $insert_milestone);
}

echo "Milestone data check complete. <a href='homepage.php'>Return to Homepage Editor</a>";
?>

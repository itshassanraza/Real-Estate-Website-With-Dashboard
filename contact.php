<?php 
include("config.php");

// Fetch contact information from database
$contact_query = mysqli_query($con, "SELECT * FROM contact_settings WHERE id = 1");
$contact_info = mysqli_fetch_assoc($contact_query);

// If contact_settings table doesn't exist yet or no data found, use defaults
if (!$contact_info) {
    $contact_info = [
        'address' => 'Collins Street West, Victoria 8007, Australia',
        'phone' => '+1 012 345 6789',
        'whatsapp' => '+1 987 654 3210',
        'email' => 'helpline@homelixt.com',
        'working_hours' => 'Monday - Friday: 9:00 AM - 5:00 PM',
        'map_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29921.88989279091!2d72.89392697798161!3d20.373147326844283!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be0d1d69db97345%3A0x8bc4433aecadadfd!2sROFEL%20ARTS%20%26%20COMMERCE%20COLLEGE!5e0!3m2!1sen!2sin!4v1585740130321!5m2!1sen!2sin',
        'facebook' => 'https://facebook.com/homelixt',
        'twitter' => 'https://twitter.com/homelixt',
        'instagram' => 'https://instagram.com/homelixt',
        'linkedin' => 'https://linkedin.com/company/homelixt'
    ];
}

$error = "";
$msg = "";
if (isset($_POST['send'])) {
    // Sanitize inputs to prevent SQL injection
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $subject = mysqli_real_escape_string($con, $_POST['subject']);
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $status = 'New'; // Default status for new inquiries
    $created_at = date('Y-m-d H:i:s'); // Current timestamp
    
    if (!empty($name) && !empty($email) && !empty($phone) && !empty($subject) && !empty($message)) {
        // First check if contact table exists, if not create it
        $check_table = mysqli_query($con, "SHOW TABLES LIKE 'contact'");
        if(mysqli_num_rows($check_table) == 0) {
            // Create the contact table
            $create_table = mysqli_query($con, "CREATE TABLE `contact` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `name` varchar(100) NOT NULL,
                `email` varchar(100) NOT NULL,
                `phone` varchar(20) NOT NULL,
                `subject` varchar(255) NOT NULL,
                `message` text NOT NULL,
                `status` enum('New','Read','Replied','Closed') NOT NULL DEFAULT 'New',
                `created_at` datetime NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
        
        // Insert the contact form data
        $sql = "INSERT INTO contact (name, email, phone, subject, message, status, created_at) 
                VALUES ('$name', '$email', '$phone', '$subject', '$message', '$status', '$created_at')";
        $result = mysqli_query($con, $sql);
        
        if ($result) {
            $msg = "<div class='bg-green-100 text-green-800 p-4 rounded-lg mb-4'>Message Sent Successfully! We'll get back to you soon.</div>";
            
            // Clear form fields after successful submission
            $_POST = array();
        } else {
            $error = "<div class='bg-red-100 text-red-800 p-4 rounded-lg mb-4'>Message Not Sent: " . mysqli_error($con) . "</div>";
        }
    } else {
        $error = "<div class='bg-red-100 text-red-800 p-4 rounded-lg mb-4'>Please Fill All the Fields</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Homelixt - Contact Us</title>
    <link rel="shortcut icon" href="images/favicon.ico">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1750A8',
                        secondary: '#0F3460',
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- AOS Animation Library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-pattern {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32' width='32' height='32' fill='none' stroke='rgba(0, 112, 243, 0.1)' stroke-width='1'%3E%3Cpath d='M0 4 L4 0 L8 4 L4 8 Z'/%3E%3Cpath d='M28 4 L32 0 L28 8 L24 4 Z'/%3E%3Cpath d='M4 28 L0 32 L4 24 L8 28 Z'/%3E%3Cpath d='M28 28 L32 24 L28 32 L24 28 Z'/%3E%3C/svg%3E");
            background-size: 32px 32px;
        }
        .contact-icon-box {
            transition: all 0.3s ease;
        }
        .contact-icon-box:hover {
            transform: translateY(-5px);
        }
        .contact-icon {
            transition: all 0.3s ease;
        }
        .contact-icon-box:hover .contact-icon {
            transform: scale(1.2);
        }
    </style>
</head>
<body class="bg-gray-50">
    <div id="page-wrapper">
        <!-- Include Header -->
        <?php include("include/header.php"); ?>

        <!-- Banner -->
        <div class="relative w-full bg-cover bg-center h-[300px] bg-pattern text-white">
            <div class="absolute inset-0 bg-gradient-to-r from-primary to-secondary bg-opacity-90"></div>
            <div class="container mx-auto px-4 h-full flex items-center justify-between relative z-10">
                <div data-aos="fade-right">
                    <h2 class="text-3xl md:text-4xl font-bold mb-2">Contact Us</h2>
                    <p class="text-white/80 max-w-lg">We're here to help with any questions you have about our properties or services. Reach out to us today.</p>
                </div>
                <nav aria-label="breadcrumb" class="hidden md:block" data-aos="fade-left">
                    <ol class="flex space-x-2 text-sm">
                        <li><a href="index.php" class="hover:text-blue-400">Home</a></li>
                        <li>/</li>
                        <li class="text-gray-300">Contact</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Contact Cards -->
        <div class="container mx-auto px-4 -mt-16 relative z-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Phone -->
                <div class="bg-white rounded-xl shadow-md p-6 text-center contact-icon-box" data-aos="fade-up" data-aos-delay="100">
                    <div class="mx-auto w-16 h-16 flex items-center justify-center bg-blue-100 rounded-full mb-4">
                        <i class="fas fa-phone-alt text-primary text-xl contact-icon"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Phone Number</h3>
                    <p class="text-gray-500 mb-2"><?php echo $contact_info['phone']; ?></p>
                    <a href="tel:<?php echo str_replace([' ', '+'], '', $contact_info['phone']); ?>" class="text-primary hover:underline font-medium">Call Now</a>
                </div>
                
                <!-- WhatsApp -->
                <div class="bg-white rounded-xl shadow-md p-6 text-center contact-icon-box" data-aos="fade-up" data-aos-delay="200">
                    <div class="mx-auto w-16 h-16 flex items-center justify-center bg-green-100 rounded-full mb-4">
                        <i class="fab fa-whatsapp text-green-600 text-xl contact-icon"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">WhatsApp</h3>
                    <p class="text-gray-500 mb-2"><?php echo $contact_info['whatsapp']; ?></p>
                    <a href="https://wa.me/<?php echo str_replace([' ', '+'], '', $contact_info['whatsapp']); ?>" target="_blank" class="text-green-600 hover:underline font-medium">Chat Now</a>
                </div>
                
                <!-- Email -->
                <div class="bg-white rounded-xl shadow-md p-6 text-center contact-icon-box" data-aos="fade-up" data-aos-delay="300">
                    <div class="mx-auto w-16 h-16 flex items-center justify-center bg-orange-100 rounded-full mb-4">
                        <i class="fas fa-envelope text-orange-600 text-xl contact-icon"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Email Address</h3>
                    <p class="text-gray-500 mb-2"><?php echo $contact_info['email']; ?></p>
                    <a href="mailto:<?php echo $contact_info['email']; ?>" class="text-orange-600 hover:underline font-medium">Email Now</a>
                </div>
            </div>
        </div>

        <!-- Contact Section -->
        <div class="py-16">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Contact Information -->
                    <div class="bg-gradient-to-br from-primary to-secondary text-white p-8 rounded-xl shadow-md" data-aos="fade-right">
                        <h3 class="text-2xl font-bold mb-6">Contact Information</h3>
                        <ul class="space-y-8">
                            <li class="flex items-start">
                                <div class="bg-white/20 p-3 rounded-full mr-4">
                                    <i class="fas fa-map-marker-alt text-white"></i>
                                </div>
                                <div>
                                    <h5 class="font-semibold text-lg">Office Address</h5>
                                    <p class="text-white/80"><?php echo nl2br($contact_info['address']); ?></p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <div class="bg-white/20 p-3 rounded-full mr-4">
                                    <i class="far fa-clock text-white"></i>
                                </div>
                                <div>
                                    <h5 class="font-semibold text-lg">Working Hours</h5>
                                    <p class="text-white/80"><?php echo $contact_info['working_hours']; ?></p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <div class="bg-white/20 p-3 rounded-full mr-4">
                                    <i class="fas fa-phone-alt text-white"></i>
                                </div>
                                <div>
                                    <h5 class="font-semibold text-lg">Call Us</h5>
                                    <p class="text-white/80"><?php echo $contact_info['phone']; ?></p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <div class="bg-white/20 p-3 rounded-full mr-4">
                                    <i class="fas fa-envelope text-white"></i>
                                </div>
                                <div>
                                    <h5 class="font-semibold text-lg">Email Address</h5>
                                    <p class="text-white/80"><?php echo $contact_info['email']; ?></p>
                                </div>
                            </li>
                        </ul>
                        
                        <div class="mt-10">
                            <h5 class="font-semibold text-lg mb-3">Follow Us</h5>
                            <div class="flex space-x-3">
                                <?php if(!empty($contact_info['facebook'])): ?>
                                <a href="<?php echo $contact_info['facebook']; ?>" target="_blank" class="bg-white/20 hover:bg-white/30 p-3 rounded-full transition-all">
                                    <i class="fab fa-facebook-f text-white"></i>
                                </a>
                                <?php endif; ?>
                                
                                <?php if(!empty($contact_info['twitter'])): ?>
                                <a href="<?php echo $contact_info['twitter']; ?>" target="_blank" class="bg-white/20 hover:bg-white/30 p-3 rounded-full transition-all">
                                    <i class="fab fa-twitter text-white"></i>
                                </a>
                                <?php endif; ?>
                                
                                <?php if(!empty($contact_info['instagram'])): ?>
                                <a href="<?php echo $contact_info['instagram']; ?>" target="_blank" class="bg-white/20 hover:bg-white/30 p-3 rounded-full transition-all">
                                    <i class="fab fa-instagram text-white"></i>
                                </a>
                                <?php endif; ?>
                                
                                <?php if(!empty($contact_info['linkedin'])): ?>
                                <a href="<?php echo $contact_info['linkedin']; ?>" target="_blank" class="bg-white/20 hover:bg-white/30 p-3 rounded-full transition-all">
                                    <i class="fab fa-linkedin-in text-white"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="col-span-2" data-aos="fade-left">
                        <h2 class="text-3xl font-bold text-gray-800 mb-6">Get In Touch</h2>
                        <?php echo $msg; ?><?php echo $error; ?>
                        <form action="#" method="post" class="bg-white p-8 rounded-xl shadow-md">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Your Name</label>
                                    <input type="text" name="name" placeholder="John Doe" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Email Address</label>
                                    <input type="email" name="email" placeholder="your@email.com" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Phone</label>
                                    <input type="tel" name="phone" placeholder="Your phone number" maxlength="10" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Subject</label>
                                    <input type="text" name="subject" placeholder="How can we help you?" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-gray-700 font-medium mb-2">Message</label>
                                    <textarea name="message" placeholder="Your message here..." rows="5" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"></textarea>
                                </div>
                            </div>
                            <button type="submit" name="send" class="mt-6 bg-primary hover:bg-secondary transition-colors text-white font-medium py-3 px-6 rounded-lg w-full md:w-auto flex items-center justify-center gap-2">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map -->
        <div class="w-full h-[450px] mt-8">
            <iframe src="<?php echo $contact_info['map_embed']; ?>" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="rounded-none md:rounded-lg shadow-md"></iframe>
        </div>

        <!-- Include Footer -->
        <?php include("include/footer.php"); ?>

        <!-- Scroll to Top -->
        <a href="#" id="scrollToTop" class="fixed bottom-6 right-6 bg-primary text-white p-3 rounded-full hover:bg-secondary transition-all shadow-lg scale-0 z-50">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
            </svg>
        </a>
    </div>

    <!-- JavaScript -->
    <script src="js/jquery.min.js"></script>
    <!-- AOS Animation Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize AOS animations
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
            
            // Scroll to top button
            $(window).scroll(function() {
                if ($(this).scrollTop() > 300) {
                    $('#scrollToTop').addClass('scale-100');
                } else {
                    $('#scrollToTop').removeClass('scale-100');
                }
            });
            
            $('#scrollToTop').click(function(e) {
                e.preventDefault();
                $('html, body').animate({scrollTop: 0}, 800);
            });
        });
    </script>
</body>
</html>
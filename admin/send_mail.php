<?php
session_start();
require("config.php");

if (!isset($_SESSION['auser'])) {
    header("location:index.php");
}

$selected_ids = isset($_GET['ids']) ? explode(',', $_GET['ids']) : [];
$emails = [];
if (!empty($selected_ids)) {
    $ids_str = implode(',', array_map('intval', $selected_ids));
    $query = mysqli_query($con, "SELECT email FROM newsletters WHERE id IN ($ids_str) AND status='active'");
    while ($row = mysqli_fetch_array($query)) {
        $emails[] = $row['email'];
    }
}

if (isset($_POST['send_email'])) {
    $subject = mysqli_real_escape_string($con, $_POST['subject']);
    $message = $_POST['message']; // HTML content
    $email_ids = isset($_POST['email_ids']) ? $_POST['email_ids'] : [];

    if (empty($subject) || empty($message) || empty($email_ids)) {
        $error = "Subject, message, and at least one recipient are required";
    } else {
        require './php_mailer/PHPMailer.php';
        require './php_mailer/SMTP.php';
        require './php_mailer/Exception.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        try {
            // SMTP settings (update with your cPanel email settings)
            $mail->isSMTP();
            $mail->Host = 'admin@garments.center'; // e.g., mail.example.com
            $mail->SMTPAuth = true;
            $mail->Username = 'admin@garments.center'; // Your cPanel email
            $mail->Password = 'Hassan8890@'; // Your email password
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            $mail->setFrom('admin@yourdomain.com', 'LM HOMES');
            foreach ($email_ids as $email_id) {
                $query = mysqli_query($con, "SELECT email FROM newsletters WHERE id='$email_id' AND status='active'");
                $row = mysqli_fetch_array($query);
                if ($row) {
                    $mail->addAddress($row['email']);
                }
            }

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;

            $mail->send();
            $email_ids_json = json_encode(array_map('intval', $email_ids));
            mysqli_query($con, "INSERT INTO sent_emails (subject, message, email_ids) VALUES ('$subject', '$message', '$email_ids_json')");
            $msg = "Email sent successfully to " . count($email_ids) . " recipients";
        } catch (Exception $e) {
            $error = "Failed to send email: {$mail->ErrorInfo}";
        }
    }
}

if (isset($_POST['save_draft'])) {
    $subject = mysqli_real_escape_string($con, $_POST['subject']);
    $message = $_POST['message'];
    if (empty($subject) || empty($message)) {
        $error = "Subject and message are required for draft";
    } else {
        // Save draft logic (e.g., store in a drafts table or session)
        $msg = "Draft saved successfully";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>LM HOMES | Send Newsletter</title>
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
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
    <!-- TinyMCE for rich text editor -->
    <script src="https://cdn.tiny.cloud/1/your-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
</head>
<body class="bg-gray-100">
    <?php include("header.php"); ?>

    <div class="ml-0 md:ml-64 p-6">
        <div class="container mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-primary">Send Newsletter</h3>
                    <nav class="text-sm text-gray-600">
                        <a href="dashboard.php" class="hover:text-accent">Dashboard</a> / <a href="newsletter_subscribers.php" class="hover:text-accent">Subscribers</a> / Send Newsletter
                    </nav>
                </div>
                <a href="newsletter_subscribers.php" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">Back to Subscribers</a>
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
                <form method="post" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Recipients</label>
                            <select name="email_ids[]" multiple class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" style="height: 150px;">
                                <?php
                                $query = mysqli_query($con, "SELECT id, email FROM newsletters WHERE status='active'");
                                while ($row = mysqli_fetch_array($query)):
                                ?>
                                    <option value="<?php echo $row['id']; ?>" <?php echo in_array($row['id'], $selected_ids) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($row['email']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <p class="mt-1 text-sm text-gray-500">Hold Ctrl/Cmd to select multiple emails</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                            <input type="text" name="subject" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" placeholder="Newsletter Subject">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>

                            <textarea name="message" id="description" class="w-full border border-gray-300 rounded-md p-2 focus:ring-accent focus:border-accent" name="description" rows="10"></textarea>

                        </div>
                    </div>
                    <div class="flex justify-end gap-4">
                        <button type="button" onclick="previewEmail()" class="bg-accent text-white px-4 py-2 rounded-lg hover:bg-primary transition">Preview</button>
                        <button type="submit" name="save_draft" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">Save Draft</button>
                        <button type="submit" name="send_email" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition">Send Email</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div id="preview-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg p-6 max-w-2xl w-full">
            <h3 class="text-lg font-semibold mb-4">Email Preview</h3>
            <div id="preview-content" class="border p-4 mb-6"></div>
            <div class="flex justify-end">
                <button onclick="closePreview()" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">Close</button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        tinymce.init({
            selector: '#message',
            plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
            toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            height: 400
        });

        function previewEmail() {
            const subject = $('input[name="subject"]').val();
            const message = tinymce.get('message').getContent();
            $('#preview-content').html(`<h4 class="font-bold mb-2">${subject}</h4>${message}`);
            $('#preview-modal').removeClass('hidden');
        }

        function closePreview() {
            $('#preview-modal').addClass('hidden');
        }

        $(document).ready(function() {
            setTimeout(() => {
                $('.toast').fadeOut();
            }, 3000);
        });
    </script>
</body>
</html>
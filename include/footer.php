<footer class="bg-gray-900 text-white pt-16 pb-8">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Logo and Newsletter -->
            <div>
                <a href="index.php" class="flex items-center mb-4">
                    <div class="bg-blue-600 text-white p-1.5 rounded mr-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <span class="font-bold text-xl text-white">Homelixt</span>
                </a>
                <p class="text-gray-400 mb-4">Subscribe to our newsletter and get the latest updates straight to your inbox.</p>
                <form id="footer-newsletter-form" action="subscribe.php" method="POST" class="flex flex-col w-full">
                    <div class="flex items-center mb-2">
                        <input type="email" name="email" placeholder="Enter your email" class="w-full p-3 bg-gray-800 border border-gray-700 rounded-l-full focus:outline-none focus:ring-2 focus:ring-blue-400 text-white" required>
                        <button type="submit" class="bg-blue-600 text-white p-3 rounded-r-full hover:bg-blue-700 transition">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                    <div id="footer-newsletter-message" class="text-sm mt-1 min-h-[20px]"></div>
                </form>
                <div class="flex space-x-4 mt-4">
                    <a href="#" class="bg-gray-800 hover:bg-blue-600 w-10 h-10 rounded-full flex items-center justify-center transition-colors">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="bg-gray-800 hover:bg-blue-600 w-10 h-10 rounded-full flex items-center justify-center transition-colors">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="bg-gray-800 hover:bg-blue-600 w-10 h-10 rounded-full flex items-center justify-center transition-colors">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="bg-gray-800 hover:bg-blue-600 w-10 h-10 rounded-full flex items-center justify-center transition-colors">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>
            
            <!-- Services -->
            <div>
                <h4 class="text-lg font-semibold text-white mb-6">Services</h4>
                <ul class="space-y-3 text-gray-400">
                    <li><a href="#" class="hover:text-blue-400 transition-colors flex items-center">
                        <i class="fas fa-chevron-right text-sm mr-2 text-blue-500"></i> Roof Inspection
                    </a></li>
                    <li><a href="#" class="hover:text-blue-400 transition-colors flex items-center">
                        <i class="fas fa-chevron-right text-sm mr-2 text-blue-500"></i> Pest Control
                    </a></li>
                    <li><a href="#" class="hover:text-blue-400 transition-colors flex items-center">
                        <i class="fas fa-chevron-right text-sm mr-2 text-blue-500"></i> Moss Removal
                    </a></li>
                    <li><a href="#" class="hover:text-blue-400 transition-colors flex items-center">
                        <i class="fas fa-chevron-right text-sm mr-2 text-blue-500"></i> Roof Cleaning
                    </a></li>
                    <li><a href="#" class="hover:text-blue-400 transition-colors flex items-center">
                        <i class="fas fa-chevron-right text-sm mr-2 text-blue-500"></i> Snow Removal
                    </a></li>
                </ul>
            </div>
            
            <!-- Useful Links -->
            <div>
                <h4 class="text-lg font-semibold text-white mb-6">Useful Links</h4>
                <ul class="space-y-3 text-gray-400">
                    <li><a href="about.php" class="hover:text-blue-400 transition-colors flex items-center">
                        <i class="fas fa-chevron-right text-sm mr-2 text-blue-500"></i> About Us
                    </a></li>
                    <li><a href="#" class="hover:text-blue-400 transition-colors flex items-center">
                        <i class="fas fa-chevron-right text-sm mr-2 text-blue-500"></i> Our Team
                    </a></li>
                    <li><a href="#" class="hover:text-blue-400 transition-colors flex items-center">
                        <i class="fas fa-chevron-right text-sm mr-2 text-blue-500"></i> Recent Blogs
                    </a></li>
                    <li><a href="#" class="hover:text-blue-400 transition-colors flex items-center">
                        <i class="fas fa-chevron-right text-sm mr-2 text-blue-500"></i> Projects
                    </a></li>
                    <li><a href="contact.php" class="hover:text-blue-400 transition-colors flex items-center">
                        <i class="fas fa-chevron-right text-sm mr-2 text-blue-500"></i> Contact Us
                    </a></li>
                </ul>
            </div>
            
            <!-- Contact -->
            <div>
                <h4 class="text-lg font-semibold text-white mb-6">Contact</h4>
                <ul class="space-y-3 text-gray-400">
                    <li class="flex items-start">
                        <i class="fas fa-envelope mt-1.5 mr-3 text-blue-500"></i>
                        <a href="mailto:helpline@homelixt.com" class="hover:text-blue-400">helpline@homelixt.com</a>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-phone-alt mt-1.5 mr-3 text-blue-500"></i>
                        <a href="tel:+12463450695" class="hover:text-blue-400">+1 246-345-0695</a>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt mt-1.5 mr-3 text-blue-500"></i>
                        <span>Collins Street West, Victoria 8007, Australia</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
            <p class="text-gray-400">© <?php echo date("Y"); ?> Homelixt. All rights reserved.</p>
            <div class="flex space-x-6 mt-4 md:mt-0 text-gray-400">
                <a href="#" class="hover:text-blue-400 transition-colors">Terms & Condition</a>
                <a href="#" class="hover:text-blue-400 transition-colors">Privacy Policy</a>
                <a href="contact.php" class="hover:text-blue-400 transition-colors">Contact Us</a>
            </div>
        </div>
    </div>
</footer>

<!-- Scroll to top --> 
<a href="#" class="fixed bottom-6 right-6 bg-blue-600 text-white p-3 rounded-full hover:bg-blue-700 transition shadow-lg z-50">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
    </svg>
</a>



<!-- Add this JavaScript at the end of your footer file, before the closing </body> tag -->
<script>
// Handle newsletter submissions via AJAX
document.addEventListener('DOMContentLoaded', function() {
    // Function to handle form submission
    function handleNewsletterForm(formId, messageId) {
        const form = document.getElementById(formId);
        if (!form) return;
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const messageContainer = document.getElementById(messageId);
            const formData = new FormData(form);
            
            // Show loading state
            const submitButton = form.querySelector('button[type="submit"]');
            const originalButtonText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';
            submitButton.disabled = true;
            
            fetch('subscribe.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                // Reset button
                submitButton.innerHTML = originalButtonText;
                submitButton.disabled = false;
                
                // Show message
                if (data.status === 'success') {
                    messageContainer.innerHTML = `<span class="text-green-400">${data.message}</span>`;
                    form.reset();
                } else if (data.status === 'info') {
                    messageContainer.innerHTML = `<span class="text-blue-300">${data.message}</span>`;
                } else {
                    messageContainer.innerHTML = `<span class="text-red-400">${data.message}</span>`;
                }
                
                // Hide message after 5 seconds
                setTimeout(() => {
                    messageContainer.innerHTML = '';
                }, 5000);
            })
            .catch(error => {
                submitButton.innerHTML = originalButtonText;
                submitButton.disabled = false;
                messageContainer.innerHTML = '<span class="text-red-400">An error occurred. Please try again.</span>';
            });
        });
    }
    
    // Initialize form handlers
    handleNewsletterForm('homepage-newsletter-form', 'homepage-newsletter-message');
    handleNewsletterForm('footer-newsletter-form', 'footer-newsletter-message');
});
</script>
</main>
    
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p>&copy; <?php echo date('Y'); ?> TechVerse. All rights reserved.</p>
                <div class="footer-links">
                    <a href="index.php">Home</a>
                    <a href="contact.php">Contact-Us</a>

                    <?php if (isLoggedIn()): ?>
                        <a href="create-blog.php">Write</a>
                    <?php else: ?>
                        <a href="register.php">Sign Up</a>
                        <a href="login.php">Sign In</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>

    <script src="/Blog-app/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- EmailJS SDK -->
   <script src="https://cdn.emailjs.com/dist/email.min.js"></script>
   <script>
  (function() {
       emailjs.init("<?php echo $_ENV['EMAILJS_PUBLIC_KEY']; ?>");
  })();
</script>

</body>
</html>

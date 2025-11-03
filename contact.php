<?php
$pageTitle = "Contact Us - TechVerse";
include 'includes/header.php';
require_once 'config/database.php';

?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="text-center mb-4">
                <h1 class="display-5 fw-bold">Contact Us</h1>
                <p class="text-muted">We’d love to hear from you! Fill out the form below to get in touch.</p>
            </div>

            <form id="contact-form" class="shadow p-4 rounded bg-light">
                <div class="mb-3">
                    <label for="name" class="form-label">Your Name</label>
                    <input type="text" name="from_name" id="name" class="form-control" placeholder="Enter your name" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Your Email</label>
                    <input type="email" name="from_email" id="email" class="form-control" placeholder="Enter your email" required>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea name="message" id="message" rows="5" class="form-control" placeholder="Type your message..." required></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">Send Message</button>
            </form>

        </div>
    </div>
</div>

<!-- EmailJS Integration Script -->

<script src="https://cdn.emailjs.com/dist/email.min.js"></script>
<script>
  (function() {
    
    emailjs.init("<?php echo $_ENV['EMAILJS_PUBLIC_KEY']; ?>");
  })();

  document.getElementById('contact-form').addEventListener('submit', function(event) {
    event.preventDefault();

    // Show temporary sending message
    const btn = event.target.querySelector('button');
    const originalText = btn.textContent;
    btn.textContent = "Sending...";
    btn.disabled = true;

    const serviceID = "<?php echo $_ENV['EMAILJS_SERVICE_ID']; ?>";
    const templateID = "<?php echo $_ENV['EMAILJS_TEMPLATE_ID']; ?>";

    emailjs.sendForm(serviceID, templateID, this)
      .then(function() {
        alert("✅ Thank you! Your message has been sent successfully.");
        document.getElementById('contact-form').reset();
      }, function(error) {
        alert("❌ Failed to send your message. Please try again.");
        console.error('EmailJS Error:', error);
      })
      .finally(() => {
        btn.textContent = originalText;
        btn.disabled = false;
      });
  });
</script>

<?php include 'includes/footer.php'; ?>

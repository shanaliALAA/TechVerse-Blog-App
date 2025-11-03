// Modern Blog Application JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // Navbar scroll effect
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Auto-hide messages
    const messages = document.querySelectorAll('.message');
    messages.forEach(msg => {
        setTimeout(() => {
            msg.style.transition = 'opacity 0.3s, transform 0.3s';
            msg.style.opacity = '0';
            msg.style.transform = 'translateY(-10px)';
            setTimeout(() => msg.remove(), 300);
        }, 5000);
    });

    // Initialize SimpleMDE
    const contentTextarea = document.getElementById('content');
    if (contentTextarea) {
        window.simplemde = new SimpleMDE({
            element: contentTextarea,
            spellChecker: false,
            placeholder: "Write your story here...\n\nMarkdown tips:\n- Use **bold** for bold text\n- Use *italic* for italic text\n- Use ## for headings\n- Use - for bullet points",
            status: ['lines', 'words'],
            toolbar: [
                "bold", "italic", "heading", "|",
                "quote", "unordered-list", "ordered-list", "|",
                "link", "image", "|",
                "preview", "guide"
            ]
        });
        
        // Ensure SimpleMDE content is saved to textarea
        const form = contentTextarea.closest('form');
        if (form) {
            form.addEventListener('submit', function() {
                contentTextarea.value = window.simplemde.value();
                console.log('SimpleMDE content saved:', contentTextarea.value);
            });
        }
    }

    // Confirm delete
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this story? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });

    // Form validation - Register
    const registerForm = document.querySelector('form[action*="register"]');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (username.length < 3) {
                alert('Username must be at least 3 characters long');
                e.preventDefault();
                return false;
            }

            if (!isValidEmail(email)) {
                alert('Please enter a valid email address');
                e.preventDefault();
                return false;
            }

            if (password.length < 6) {
                alert('Password must be at least 6 characters long');
                e.preventDefault();
                return false;
            }

            if (password !== confirmPassword) {
                alert('Passwords do not match');
                e.preventDefault();
                return false;
            }
        });
    }

    // Form validation - Login
    const loginForm = document.querySelector('form[action*="login"]');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;

            if (username === '' || password === '') {
                alert('Please fill in all fields');
                e.preventDefault();
                return false;
            }
        });
    }

    // Form validation - Blog
    const blogForms = document.querySelectorAll('form[action*="blog"]');
    blogForms.forEach(form => {
        // Skip if already has custom handler
        if (form.id === 'createBlogForm' || form.id === 'editBlogForm') {
            return;
        }
        
        form.addEventListener('submit', function(e) {
            const title = document.getElementById('title')?.value.trim();
            const content = document.getElementById('content')?.value.trim();

            if (!title || !content) {
                alert('Please fill in all fields');
                e.preventDefault();
                return false;
            }

            if (title.length < 5) {
                alert('Title must be at least 5 characters long');
                e.preventDefault();
                return false;
            }

            if (content.length < 20) {
                alert('Content must be at least 20 characters long');
                e.preventDefault();
                return false;
            }
        });
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                document.querySelector(href).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    // Scroll to top button
    createScrollToTopButton();

    // Animate blog cards on scroll
    animateOnScroll();

    // Add loading state to form buttons
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<span class="loading"></span> Loading...';
                submitBtn.disabled = true;
            }
        });
    });
});

// Helper Functions
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function createScrollToTopButton() {
    const button = document.createElement('button');
    button.className = 'scroll-to-top';
    button.innerHTML = '↑';
    button.style.display = 'none';
    
    button.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            button.style.display = 'block';
        } else {
            button.style.display = 'none';
        }
    });
    
    document.body.appendChild(button);
}

function animateOnScroll() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, index * 100);
            }
        });
    }, {
        threshold: 0.1
    });

    document.querySelectorAll('.blog-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(card);
    });
}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CoderHub - Creative Web Developer Portfolio. Specializing in modern web applications and responsive design.">
    <meta name="keywords" content="web developer, freelance, portfolio, web development">
    <meta name="theme-color" content="#FFD700">
    
    <title>CoderHub - Creative Web Developer</title>
    
    <!-- Bootstrap CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom Styles -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- ================================================================
         Navigation Bar
         ================================================================ -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#home">
                <i class="fas fa-code me-2"></i>CoderHub
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#about"><i class="fas fa-user me-1"></i>About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#experience"><i class="fas fa-briefcase me-1"></i>Experience</a></li>
                    <li class="nav-item"><a class="nav-link" href="#portfolio"><i class="fas fa-folder me-1"></i>Portfolio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services"><i class="fas fa-cogs me-1"></i>Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact"><i class="fas fa-envelope me-1"></i>Contact</a></li>
                    <li class="nav-item ms-2">
                        <a class="nav-link" href="login.php" title="Admin Panel">
                            <i class="fas fa-lock"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ================================================================
         Hero Section
         ================================================================ -->
    <header class="hero" id="home">
        <div class="hero-content">
            <div class="container">
                <h1 class="fade-in">Welcome to CoderHub</h1>
                <p class="fade-in" style="animation-delay: 0.1s;">Creative Web Developer</p>
                <div class="fade-in" style="animation-delay: 0.2s;">
                    <a href="#portfolio" class="btn btn-primary btn-lg me-2" style="background-color: var(--primary-color); color: #000; font-weight: bold; border: none; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3); transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#DAA520'; this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 25px rgba(0, 0, 0, 0.4)'; this.style.letterSpacing='0.5px';" onmouseout="this.style.backgroundColor='var(--primary-color)'; this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0, 0, 0, 0.3)'; this.style.letterSpacing='0px';">
                        <i class="fas fa-eye me-2"></i>View My Work
                    </a>
                    <a href="#contact" class="btn btn-lg" style="background-color: transparent; color: #fff; border: 2px solid #fff; font-weight: bold; box-shadow: 0 2px 10px rgba(255, 255, 255, 0.2); transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#fff'; this.style.color='var(--primary-color)'; this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 25px rgba(255, 255, 255, 0.4)'; this.style.letterSpacing='0.5px';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#fff'; this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(255, 255, 255, 0.2)'; this.style.letterSpacing='0px';">
                        <i class="fas fa-comments me-2"></i>Get In Touch
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- ================================================================
             About Section
             ================================================================ -->
        <section id="about" class="light">
            <div class="container">
                <h2 class="section-title"><i class="fas fa-user me-2"></i>About Me</h2>
                <div class="row g-4 align-items-center">
                    <div class="col-lg-5">
                        <div class="card h-100">
                            <div class="card-body text-center p-4">
                                <img src="thisISme.png" alt="Carl Profile" class="rounded-circle" style="width: 200px; height: 200px; object-fit: cover; border: 4px solid var(--primary-color); margin-bottom: 20px;">
                                <h3 style="color: var(--primary-color);">John Carl Ray R. Lelis</h3>
                                <p class="text-muted">Creative Web Developer</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="slide-in-right">
                            <h3>Hello! 👋</h3>
                            <p>I'm a passionate web developer with a strong foundation in modern web technologies. I graduated with a Bachelor of Science in Information Technologies from St. Mary's College of Bansalan Inc. in April 2024.</p>
                            
                            <h4 class="mt-4">What I Do</h4>
                            <p>I specialize in creating beautiful, functional, and user-friendly web applications.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================
             Job Experiences Section
             ================================================================ -->
        <section id="experience" class="dark">
            <div class="container">
                <h2 class="section-title"><i class="fas fa-briefcase me-2"></i>Job Experiences</h2>
                <div id="job-experiences-container" class="row g-4"></div>
            </div>
        </section>

        <!-- ================================================================
             Portfolio Section
             ================================================================ -->
        <section id="portfolio" class="light">
            <div class="container">
                <h2 class="section-title"><i class="fas fa-folder-open me-2"></i>Portfolio</h2>
                <p class="section-subtitle">Check out some of my recent projects and works</p>
                <div id="portfolio-container" class="row g-4"></div>
            </div>
        </section>

        <!-- ================================================================
             Services Section
             ================================================================ -->
        <section id="services" class="dark">
            <div class="container">
                <h2 class="section-title"><i class="fas fa-cogs me-2"></i>Services</h2>
                <p class="section-subtitle">What I can do for you</p>
                
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="card h-100">
                            <div class="card-header text-center">
                                <i class="fas fa-globe" style="font-size: 2.5rem;"></i>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Web Development</h5>
                                <p class="card-text">Custom website development tailored to your needs. From simple static sites to complex dynamic applications.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card h-100">
                            <div class="card-header text-center">
                                <i class="fas fa-palette" style="font-size: 2.5rem;"></i>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">UI/UX Design</h5>
                                <p class="card-text">Beautiful and intuitive user interfaces that enhance user experience and engagement.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card h-100">
                            <div class="card-header text-center">
                                <i class="fas fa-wrench" style="font-size: 2.5rem;"></i>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Maintenance & Support</h5>
                                <p class="card-text">Ongoing support and maintenance to keep your website running smoothly and securely.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================
             Commission Section
             ================================================================ -->
        <section id="commission" class="light">
            <div class="container">
                <h2 class="section-title"><i class="fas fa-file-signature me-2"></i>Hire Me</h2>
                <p class="section-subtitle">Ready for your next project? Let's work together!</p>
                
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body p-4">
                                <div id="commission-message-container"></div>
                                <form id="commission-form">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="commission-name" class="form-label">Your Name</label>
                                            <input type="text" class="form-control" id="commission-name" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="commission-email" class="form-label">Your Email</label>
                                            <input type="email" class="form-control" id="commission-email" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="commission-project-title" class="form-label">Project Title</label>
                                        <input type="text" class="form-control" id="commission-project-title" placeholder="e.g., E-commerce Website" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="commission-project-description" class="form-label">Project Description & Features</label>
                                        <textarea class="form-control" id="commission-project-description" rows="5" placeholder="Describe your project in detail..." required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="commission-price" class="form-label">Budget (PESO)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" class="form-control" id="commission-price" step="0.01" placeholder="0.00" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-paper-plane me-2"></i>Submit Commission Request
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================
             Contact Section
             ================================================================ -->
        <section id="contact" class="dark">
            <div class="container">
                <h2 class="section-title"><i class="fas fa-envelope me-2"></i>Get In Touch</h2>
                <p class="section-subtitle">Have questions? I'd love to hear from you. Send me a message!</p>
                
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body p-4">
                                <div id="message-message-container"></div>
                                <form id="message-form">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="message-name" class="form-label">Your Name</label>
                                            <input type="text" class="form-control" id="message-name" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="message-email" class="form-label">Your Email</label>
                                            <input type="email" class="form-control" id="message-email" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="message-subject" class="form-label">Subject (Optional)</label>
                                        <input type="text" class="form-control" id="message-subject" placeholder="What's this about?">
                                    </div>
                                    <div class="mb-3">
                                        <label for="message-text" class="form-label">Message</label>
                                        <textarea class="form-control" id="message-text" rows="5" placeholder="Your message here..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-send me-2"></i>Send Message
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- ================================================================
         Footer
         ================================================================ -->
    <footer>
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <h5>CoderHub</h5>
                    <p class="text-muted">Creative web development solutions for your digital presence.</p>
                </div>
                <div class="col-md-3">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="#about">About</a></li>
                        <li><a href="#portfolio">Portfolio</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="login.php">Admin</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Services</h5>
                    <ul class="footer-links">
                        <li><a href="#services">Web Development</a></li>
                        <li><a href="#services">UI/UX Design</a></li>
                        <li><a href="#services">Maintenance</a></li>
                        <li><a href="#commission">Hire Me</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Connect</h5>
                    <div class="social-links">
                        <a href="#" title="GitHub"><i class="fab fa-github"></i></a>
                        <a href="#" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
                        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="mailto:jcrlelis@gmail.com" title="Email"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 CoderHub. All Rights Reserved. | Designed & Built by John Carl Ray R. Lelis</p>
        </div>
    </footer>

    <!-- ================================================================
         Portfolio Modal
         ================================================================ -->
    <div class="modal fade" id="portfolio-modal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="portfolio-modal-label"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="" class="img-fluid mb-3 rounded" id="portfolio-modal-image" alt="">
                    <p id="portfolio-modal-description"></p>
                    <a href="#" id="portfolio-modal-url" class="btn btn-primary" target="_blank">
                        <i class="fas fa-external-link-alt me-2"></i>View Project
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="js/jquery-3.7.0.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>

    <!-- Main Application Script -->
    <script>
        $(document).ready(function() {
            const API_URL = 'api.php';
            
            // Smooth Scrolling
            $('a[href^="#"]').on('click', function(e) {
                e.preventDefault();
                const target = $(this.getAttribute('href'));
                if (target.length) {
                    $('html, body').stop().animate({
                        scrollTop: target.offset().top - 80
                    }, 1000);
                }
            });

            // Fetch and Display Job Experiences
            const fetchJobExperiences = async () => {
                try {
                    const response = await fetch(`${API_URL}/job_experiences`);
                    const jobExperiences = await response.json();
                    const container = document.getElementById('job-experiences-container');
                    container.innerHTML = '';
                    
                    if (jobExperiences.length === 0) {
                        container.innerHTML = '<div class="col-12"><p class="text-center text-muted">No job experiences yet.</p></div>';
                        return;
                    }
                    
                    jobExperiences.forEach((job, index) => {
                        const card = `
                            <div class="col-md-6 fade-in" style="animation-delay: ${index * 0.1}s;">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="mb-0">${job.position}</h5>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="card-subtitle mb-2">${job.company}</h6>
                                        <p class="card-text mb-2"><small class="text-muted"><i class="fas fa-calendar me-1"></i>${job.duration}</small></p>
                                        <p class="card-text">${job.description}</p>
                                    </div>
                                </div>
                            </div>
                        `;
                        container.innerHTML += card;
                    });
                } catch (error) {
                    console.error('Error fetching job experiences:', error);
                }
            };

            // Fetch and Display Portfolio Items
            const fetchPortfolio = async () => {
                try {
                    const response = await fetch(`${API_URL}/portfolio`);
                    const portfolio = await response.json();
                    const container = document.getElementById('portfolio-container');
                    container.innerHTML = '';
                    
                    if (portfolio.length === 0) {
                        container.innerHTML = '<div class="col-12"><p class="text-center text-muted">No portfolio items yet.</p></div>';
                        return;
                    }
                    
                    portfolio.forEach((item, index) => {
                        const shortDescription = item.description.length > 100 ? item.description.substring(0, 100) + '...' : item.description;
                        const imageUrl = item.image ? item.image : 'https://placehold.co/600x400/FFD700/212529?text=Project';
                        const card = `
                            <div class="col-md-4 fade-in" style="animation-delay: ${index * 0.1}s;">
                                <div class="card h-100" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#portfolio-modal" data-item='${JSON.stringify(item)}'>
                                    <img src="${imageUrl}" class="card-img-top" alt="${item.title}">
                                    <div class="card-body">
                                        <h5 class="card-title">${item.title}</h5>
                                        <p class="card-text">${shortDescription}</p>
                                    </div>
                                    <div class="card-footer text-center">
                                        <small class="text-primary">Click to view details</small>
                                    </div>
                                </div>
                            </div>
                        `;
                        container.innerHTML += card;
                    });
                } catch (error) {
                    console.error('Error fetching portfolio:', error);
                }
            };

            // Portfolio Modal Handler
            const portfolioModal = document.getElementById('portfolio-modal');
            if (portfolioModal) {
                portfolioModal.addEventListener('show.bs.modal', function (event) {
                    const card = event.relatedTarget;
                    const item = JSON.parse(card.getAttribute('data-item'));
                    
                    document.querySelector('#portfolio-modal .modal-title').textContent = item.title;
                    const imageUrl = item.image ? item.image : 'https://placehold.co/600x400/FFD700/212529?text=Project';
                    document.getElementById('portfolio-modal-image').src = imageUrl;
                    document.getElementById('portfolio-modal-image').alt = item.title;
                    document.getElementById('portfolio-modal-description').textContent = item.description;
                    
                    const modalUrl = document.getElementById('portfolio-modal-url');
                    if (item.url && item.url.trim() !== '') {
                        modalUrl.href = item.url;
                        modalUrl.style.display = 'inline-block';
                    } else {
                        modalUrl.style.display = 'none';
                    }
                });
            }

            // Commission Form Handler
            $('#commission-form').on('submit', function(e) {
                e.preventDefault();
                const messageContainer = $('#commission-message-container');
                
                $.ajax({
                    url: `${API_URL}/commissions`,
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        name: $('#commission-name').val(),
                        email: $('#commission-email').val(),
                        project_title: $('#commission-project-title').val(),
                        project_description: $('#commission-project-description').val(),
                        price: $('#commission-price').val(),
                        timestamp: new Date().toISOString()
                    }),
                    success: function() {
                        messageContainer.html('<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Commission request sent successfully! I\'ll review it and get back to you soon.</div>');
                        $('#commission-form')[0].reset();
                        setTimeout(() => messageContainer.html(''), 5000);
                    },
                    error: function() {
                        messageContainer.html('<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>Failed to send commission request. Please try again.</div>');
                    }
                });
            });

            // Message Form Handler
            $('#message-form').on('submit', function(e) {
                e.preventDefault();
                const messageContainer = $('#message-message-container');
                
                $.ajax({
                    url: `${API_URL}/messages`,
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        name: $('#message-name').val(),
                        email: $('#message-email').val(),
                        message: $('#message-text').val(),
                        timestamp: new Date().toISOString()
                    }),
                    success: function() {
                        messageContainer.html('<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Message sent successfully! Thank you for reaching out. I\'ll get back to you as soon as possible.</div>');
                        $('#message-form')[0].reset();
                        setTimeout(() => messageContainer.html(''), 5000);
                    },
                    error: function() {
                        messageContainer.html('<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>Failed to send message. Please try again.</div>');
                    }
                });
            });

            // Scroll Animations
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('section').forEach(section => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(20px)';
                section.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
                observer.observe(section);
            });

            // Initial Fetch
            fetchJobExperiences();
            fetchPortfolio();

            // Active Navigation Link
            $(window).on('scroll', function() {
                const scrollPosition = $(this).scrollTop();
                
                $('a[href^="#"]').each(function() {
                    const section = $(this.getAttribute('href'));
                    if (section.length) {
                        if (section.offset().top <= scrollPosition + 100) {
                            $('.nav-link').removeClass('active');
                            $(this).addClass('active');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>

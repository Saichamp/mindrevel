<?php include 'header.php'; ?>

<!-- Page Banner -->
<section class="page-banner bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="display-4 fw-bold">About <span class="text-gradient">dev3 solutions</span></h1>
               
            </div>
        </div>
    </div>
    <div class="shape shape-1">
        <img src="images/shape-1.svg" alt="Shape" width="50">
    </div>
    <div class="shape shape-3">
        <img src="images/shape-3.svg" alt="Shape" width="40">
    </div>
</section>

<!-- About Intro Section --> 
<section class="section-padding">     
    <div class="container">         
        <div class="row align-items-center">             
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">                 
                <div class="position-relative about-intro-container">                     
                    <img src="images/about-comapny.avif" alt="About dev3 solutions" class="img-fluid rounded-4 shadow about-intro-image">                     
                    <div class="experience-badge digital-flow position-absolute bg-white p-3 p-md-4 rounded-4 shadow-lg text-center">                         
                        <h3 class="text-gradient mb-0 fs-5 fs-md-4">Innovative</h3>                         
                        <p class="mb-0 small">Digital Solutions</p>                     
                    </div>                 
                </div>             
            </div>             
            <div class="col-lg-6 ps-lg-5" data-aos="fade-left">                 
                <h2>Our <span class="text-gradient">Story</span></h2>                 
                <p class="lead">Founded by recent engineering graduates with a passion for technology and innovation.</p>                 
                <p>dev3 solutions was established as a freelancing company specializing in website development, mobile applications, and digital marketing services. Our journey began when three engineering graduates decided to combine their technical expertise and creative vision to help businesses establish a strong digital presence.</p>                 
                <p>Starting with small projects, we've grown steadily by delivering high-quality solutions and maintaining strong client relationships. Our commitment to continuous support until client satisfaction has been the cornerstone of our business philosophy.</p>                 
                <p>Today, we're proud to have successfully completed various projects across different industries, from educational consultancies to real estate platforms, each reflecting our dedication to excellence and innovation.</p>                 
                <div class="mt-4">                     
                    <a href="contact.php" class="btn btn-gradient rounded-pill">Let's Work Together</a>                 
                </div>             
            </div>         
        </div>     
    </div> 
</section>

<style>
/* About Intro Section Responsive Image Styling */
.about-intro-image {
    width: 100%;
    height: auto;
    min-height: 400px;
    max-height: 600px;
    object-fit: cover;
}

.about-intro-container {
    width: 100%;
    display: inline-block;
}

.experience-badge {
    bottom: 30px;
    right: 30px;
    min-width: 160px;
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.95) !important;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.digital-flow {
    animation: digitalPulse 3s ease-in-out infinite;
}

@keyframes digitalPulse {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-5px); }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .about-intro-image {
        min-height: 350px;
        max-height: 450px;
    }
    
    .experience-badge {
        bottom: 20px;
        right: 20px;
        min-width: 140px;
    }
    
    .experience-badge h3 {
        font-size: 1.25rem !important;
    }
    
    .experience-badge p {
        font-size: 0.75rem;
    }
}

@media (max-width: 576px) {
    .about-intro-image {
        min-height: 300px;
        max-height: 350px;
    }
    
    .experience-badge {
        bottom: 15px;
        right: 15px;
        padding: 0.5rem !important;
        min-width: 120px;
    }
    
    .experience-badge h3 {
        font-size: 1rem !important;
    }
    
    .experience-badge p {
        font-size: 0.7rem;
    }
}
</style>

<!-- Vision & Mission Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-aos="fade-up">
                <h2>Our <span class="text-gradient">Vision & Mission</span></h2>
                <p class="lead">Driven by purpose and committed to excellence in everything we do.</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm digital-flow">
                    <div class="card-body p-4 p-lg-5">
                        <div class="feature-icon mb-4">
                            <i class="fas fa-lightbulb text-primary fa-3x"></i>
                        </div>
                        <h3>Our Vision</h3>
                        <p class="lead">To be the preferred digital partner for businesses seeking innovative, reliable, and transformative technology solutions.</p>
                        <p >We envision a digital landscape where businesses of all sizes can harness the power of technology to achieve their goals, connect with their audiences, and drive sustainable growth. We aim to lead this transformation by consistently delivering cutting-edge solutions that address real-world challenges.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm digital-flow">
                    <div class="card-body p-4 p-lg-5">
                        <div class="feature-icon mb-4">
                            <i class="fas fa-bullseye text-primary fa-3x"></i>
                        </div>
                        <h3>Our Mission</h3>
                        <p class="lead">To empower businesses with tailored digital solutions that drive growth, enhance user experience, and maximize ROI.</p>
                        <p>We are committed to understanding our clients' unique needs and delivering solutions that exceed their expectations. By combining technical expertise, creative thinking, and a client-centric approach, we aim to build long-lasting partnerships based on trust, transparency, and mutual success.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-aos="fade-up">
                <h2>Our <span class="text-gradient">Core Values</span></h2>
                <p class="lead">The principles that guide our work and shape our company culture.</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="value-card text-center p-4">
                    <div class="value-icon mx-auto mb-4">
                        <i class="fas fa-star text-primary fa-3x"></i>
                    </div>
                    <h4>Excellence</h4>
                    <p>We strive for excellence in every project, delivering high-quality solutions that stand the test of time.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="value-card text-center p-4">
                    <div class="value-icon mx-auto mb-4">
                        <i class="fas fa-lightbulb text-primary fa-3x"></i>
                    </div>
                    <h4>Innovation</h4>
                    <p>We embrace creativity and stay at the forefront of technological advancements to deliver innovative solutions.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="value-card text-center p-4">
                    <div class="value-icon mx-auto mb-4">
                        <i class="fas fa-handshake text-primary fa-3x"></i>
                    </div>
                    <h4>Integrity</h4>
                    <p>We conduct business with honesty, transparency, and a strong ethical foundation in all our interactions.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="value-card text-center p-4">
                    <div class="value-icon mx-auto mb-4">
                        <i class="fas fa-users text-primary fa-3x"></i>
                    </div>
                    <h4>Client Focus</h4>
                    <p>We prioritize our clients' needs and provide continuous support until complete satisfaction is achieved.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-aos="fade-up">
                <h2>Meet Our <span class="text-gradient">Team</span></h2>
                <p class="lead">The talented professionals behind dev3 solutions's success.</p>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- CEO -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="team-card">
                    <div class="team-img">
                        <img src="images/team-ceo.jpg" alt="K. Mani Kanta - CEO">
                        <div class="team-social">
                            <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="team-info">
                        <h4 class="team-name">K. Mani Kanta</h4>
                        <p class="team-role">CEO & Founder</p>
                        <div class="team-bio">
                            <p>Mani Kanta leads dev3 solutions with a vision to transform how businesses approach digital technology. With expertise in business strategy and client relations, he ensures that every project aligns with the client's objectives and delivers measurable results.</p>
                            <div class="team-skills mt-3">
                                <span class="badge bg-primary">Business Strategy</span>
                                <span class="badge bg-primary">Client Relations</span>
                                <span class="badge bg-primary">Project Management</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- CTO -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="team-card">
                    <div class="team-img">
                        <img src="images/team-cto.jpg" alt="P. Siva RamaKrishna ManiVarma - CTO">
                        <div class="team-social">
                            <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="team-info">
                        <h4 class="team-name">P. Siva RamaKrishna ManiVarma</h4>
                        <p class="team-role">CTO</p>
                        <div class="team-bio">
                            <p>As dev3 solutions's technical backbone, Siva brings deep expertise in web and mobile application development. He oversees the technical aspects of all projects, ensuring that the solutions we deliver are robust, scalable, and built using the latest technologies.</p>
                            <div class="team-skills mt-3">
                                <span class="badge bg-primary">Web Development</span>
                                <span class="badge bg-primary">Mobile Apps</span>
                                <span class="badge bg-primary">System Architecture</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
          
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-aos="fade-up">
                <h2>Why <span class="text-gradient">Choose Us</span>?</h2>
                <p class="lead">What sets dev3 solutions apart from other service providers.</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card digital-flow h-100">
                    <div class="service-icon">
                        <i class="fas fa-thumbs-up"></i>
                    </div>
                    <h4>Continuous Support</h4>
                    <p>We believe in building long-term relationships with our clients. That's why we provide continuous support until you're completely satisfied with the results.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card digital-flow h-100">
                    <div class="service-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h4>Tailored Solutions</h4>
                    <p>We understand that every business is unique. Our solutions are customized to meet your specific needs and objectives, ensuring optimal results.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="service-card digital-flow h-100">
                    <div class="service-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h4>Fast Turnaround</h4>
                    <p>We value your time and deliver projects within agreed timeframes without compromising on quality or attention to detail.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="service-card digital-flow h-100">
                    <div class="service-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h4>Responsive Design</h4>
                    <p>All our digital solutions are built with responsiveness in mind, ensuring optimal performance across all devices and screen sizes.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="service-card digital-flow h-100">
                    <div class="service-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Result-Oriented Approach</h4>
                    <p>We focus on delivering measurable results that contribute to your business growth and success in the digital landscape.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="service-card digital-flow h-100">
                    <div class="service-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <h4>Competitive Pricing</h4>
                    <p>We offer high-quality services at competitive rates, providing excellent value for your investment in digital solutions.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Journey Timeline -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-aos="fade-up">
                <h2>Our <span class="text-gradient">Journey</span></h2>
                <p class="lead">The milestones that have shaped our company's growth.</p>
            </div>
        </div>
        
        <div class="timeline">
            <div class="timeline-container left" data-aos="fade-right">
                <div class="timeline-content digital-flow">
                    <h4>2025-January</h4>
                    <p>dev3 solutions was founded by three engineering graduates with a vision to provide innovative digital solutions.</p>
                </div>
            </div>
            <div class="timeline-container right" data-aos="fade-left">
                  <div class="timeline-content digital-flow">
                    <h4>2025-March</h4>
                    <p>Expanded our service offerings to include mobile application development and digital marketing. After doing multiple minor projects</p>
                </div>
               
            </div>
            <div class="timeline-container left" data-aos="fade-right">
               <div class="timeline-content digital-flow">
                    <h4>2025-April</h4>
                    <p>Completed our first major client project - an educational consultancy website for MeritMinds.</p>
                </div>
            </div>
            <div class="timeline-container right" data-aos="fade-left">
                <div class="timeline-content digital-flow">
                    <h4>2025-May</h4>
                    <p>Developed and launched Guntur Properties - a comprehensive real estate platform.</p>
                </div>
            </div>
            <div class="timeline-container left" data-aos="fade-right">
                <div class="timeline-content digital-flow">
                    <h4>Present</h4>
                    <p>Continuing to grow and innovate, with a focus on delivering exceptional digital experiences for our clients.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-5 bg-gradient-primary text-custom">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-lg-3 col-sm-6" data-aos="fade-up" data-aos-delay="100">
                <div class="stats-item">
                    <h2 class="counter" data-count="8">8</h2>
                    <p class="mb-0">Projects Completed</p>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6" data-aos="fade-up" data-aos-delay="200">
                <div class="stats-item">
                    <h2 class="counter" data-count="6">7</h2>
                    <p class="mb-0">Happy Clients</p>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6" data-aos="fade-up" data-aos-delay="300">
                <div class="stats-item">
                    <h2 class="counter" data-count="3">3</h2>
                    <p class="mb-0">Team Members</p>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6" data-aos="fade-up" data-aos-delay="400">
                <div class="stats-item">
                    <h2 class="counter" data-count="100">0</h2>
                    <p class="mb-0">Satisfaction Rate</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5 text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10" data-aos="fade-up">
                <div class="cta-content bg-white p-5 rounded-4 shadow-lg digital-flow">
                    <h2 class="mb-4">Ready to Start Your Digital Journey?</h2>
                    <p class="lead mb-4">Let's collaborate to create digital solutions that help your business thrive in the online world.</p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        
                        <a href="contact.php" class="btn btn-gradient btn-lg rounded-pill">Contact Us</a>
                        <a href="services.php" class="btn btn-gradient btn-lg rounded-pill">Our Services</a>
                                              

                        <!-- <a href="services.php" class="btn btn-outline-primary btn-lg rounded-pill">Our Services</a> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
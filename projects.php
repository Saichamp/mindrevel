<?php include 'header.php'; ?>

<!-- Page Banner -->
<section class="page-banner bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="display-4 fw-bold">Our <span class="text-gradient">Projects</span></h1>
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

<!-- Projects Intro -->
<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center" data-aos="fade-up">
                <p class="lead mb-4">We take pride in our Harvest Hub of successful projects across various industries. Each project reflects our commitment to quality, innovation, and client satisfaction.</p>
                <p>From educational consultancy websites to real estate platforms and e-commerce applications, we've delivered digital solutions that help businesses achieve their goals and enhance their online presence.</p>
            </div>
        </div>
    </div>
</section>

<!-- Project Filters -->
<section class="project-filter py-3">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center" data-aos="fade-up">
                <div class="filter-buttons mb-5">
                    <button class="btn btn-outline-primary rounded-pill m-2 filter-btn active" data-filter="all">All Projects</button>
                    <button class="btn btn-outline-primary rounded-pill m-2 filter-btn" data-filter="web">Web Development</button>
                    <button class="btn btn-outline-primary rounded-pill m-2 filter-btn" data-filter="mobile">Mobile Apps</button>
                    <button class="btn btn-outline-primary rounded-pill m-2 filter-btn" data-filter="marketing">Digital Marketing</button>
                    <button class="btn btn-outline-primary rounded-pill m-2 filter-btn" data-filter="ml">Machine Learning</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Grid -->
<section class="projects-grid pb-5">
    <div class="container">
        <div class="row g-4">
            <!-- Project 1 - MeritMinds -->
            <div class="col-lg-6 col-md-6 project-item web" id="meritminds" data-aos="fade-up" data-aos-delay="100">
                <div class="project-card">
                    <div class="project-img">
                        <img src="images/project-meritminds.png" alt="MeritMinds Consultancy" style="object-fit:contain">
                        <span class="project-category">Web Development</span>
                        <div class="project-overlay">
                            <button class="btn btn-sm btn-light rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal1">View Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h4 class="project-title">MeritMinds Consultancy</h4>
                        <p class="project-description">A comprehensive website for an educational consultancy helping students study abroad with information portal and application system.</p>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <a href="https://meritminds.co.in" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">Visit Website</a>
                            <div class="project-tech">
                                <span class="badge bg-light text-dark me-1">PHP</span>
                                <span class="badge bg-light text-dark me-1">MySQL</span>
                                <span class="badge bg-light text-dark">Bootstrap</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 2 - GunturProperties -->
            <div class="col-lg-6 col-md-6 project-item web" id="gunturproperties" data-aos="fade-up" data-aos-delay="200">
                <div class="project-card">
                    <div class="project-img">
                        <img src="images/project-gunturproperties.jpg" alt="Guntur Properties">
                        <span class="project-category">Web Development</span>
                        <div class="project-overlay">
                            <button class="btn btn-sm btn-light rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal2">View Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h4 class="project-title">Guntur Properties</h4>
                        <p class="project-description">A real estate website where users can view and post properties, with advanced search filters and interactive maps.</p>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <a href="https://gunturproperties.com" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">Visit Website</a>
                            <div class="project-tech">
                                <span class="badge bg-light text-dark me-1">React</span>
                                <span class="badge bg-light text-dark me-1">Node.js</span>
                                <span class="badge bg-light text-dark">MongoDB</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 3 - Smart HR Attendance and Management System with Geo-Fencing -->
            <div class="col-lg-4 col-md-6 project-item web ml" id="smart-hr" data-aos="fade-up" data-aos-delay="300">
                <div class="project-card">
                    <div class="project-img">
                        <img src="images/smart-hr.jpg" alt="E-commerce App">
                        <span class="project-category">Web Development</span>
                        <div class="project-overlay">
                            <button class="btn btn-sm btn-light rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal3">View Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h4 class="project-title">Smart HR Attendance and Management System with Geo-Fencing</h4>
                        <p class="project-description">A web-based system that automates attendance using facial recognition and geolocation, with manager alerts and dashboards for efficient HR operations.</p>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <button class="btn btn-sm btn-outline-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal3">Case Study</button>
                            <div class="project-tech">
                                <span class="badge bg-light text-dark me-1">PHP</span>
                                <span class="badge bg-light text-dark me-1">Bootstrap</span>
                                <span class="badge bg-light text-dark me-1">SQL</span>
                                <span class="badge bg-light text-dark">ML</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 4 - Harvest Hub Website -->
            <div class="col-lg-4 col-md-6 project-item web ui-ux" id="Harvest Hub" data-aos="fade-up" data-aos-delay="400">
                <div class="project-card">
                    <div class="project-img">
                        <img src="images/harvesthub.jpg" alt="Harvest Hub Website">
                        <span class="project-category">Web Design</span>
                        <div class="project-overlay">
                            <button class="btn btn-sm btn-light rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal4">View Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h4 class="project-title">Harvest Hub Website</h4>
                        <p class="project-description">A stunning Harvest Hub website to connect farmers and customer directly without any mediator with smart recommendations.</p>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <button class="btn btn-sm btn-outline-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal4">Case Study</button>
                            <div class="project-tech">
                                <span class="badge bg-light text-dark me-1">PHP</span>
                                <span class="badge bg-light text-dark me-1">Bootstrap</span>
                                <span class="badge bg-light text-dark me-1">ML</span>
                                <span class="badge bg-light text-dark">SQL</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 5 - Social Media Campaign -->
            <div class="col-lg-4 col-md-6 project-item marketing" id="marketing" data-aos="fade-up" data-aos-delay="500">
                <div class="project-card">
                    <div class="project-img">
                        <img src="images/project-marketing.jpg" alt="Digital Marketing">
                        <span class="project-category">Digital Marketing</span>
                        <div class="project-overlay">
                            <button class="btn btn-sm btn-light rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal5">View Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h4 class="project-title">Social Media Campaign</h4>
                        <p class="project-description">A comprehensive social media marketing campaign that increased client engagement by 200%.</p>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <button class="btn btn-sm btn-outline-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal5">Case Study</button>
                            <div class="project-tech">
                                <span class="badge bg-light text-dark me-1">Facebook</span>
                                <span class="badge bg-light text-dark me-1">Instagram</span>
                                <span class="badge bg-light text-dark">LinkedIn</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 6 - ResQpath  App -->
            <div class="col-lg-4 col-md-6 project-item mobile" id="resqpath" data-aos="fade-up" data-aos-delay="600">
                <div class="project-card">
                    <div class="project-img">
                        <img src="images/resqpath.jpg" alt="ResQpath App">
                        <span class="project-category">Mobile App</span>
                        <div class="project-overlay">
                            <button class="btn btn-sm btn-light rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal6">View Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h4 class="project-title">ResQpath</h4>
                        <p class="project-description">This mobile application is designed to assist solo travelers with offline features, including multi-language support, an offline chatbot, and an SOS button for quick access to police, hospitals, and emergency contacts.</p>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <button class="btn btn-sm btn-outline-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal6">Case Study</button>
                            <div class="project-tech">
                                <span class="badge bg-light text-dark me-1">Java</span>
                                <span class="badge bg-light text-dark me-1">Firebase</span>
                                <span class="badge bg-light text-dark">Google Maps API</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 7 - Educational Platform -->
            <div class="col-lg-4 col-md-6 project-item web ml" data-aos="fade-up" data-aos-delay="700">
                <div class="project-card">
                    <div class="project-img">
                        <img src="images/skillnext.jpg" alt="Educational Platform">
                        <span class="project-category">Web Application</span>
                        <div class="project-overlay">
                            <button class="btn btn-sm btn-light rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal7">View Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h4 class="project-title">Online Learning Platform (Skill Next)</h4>
                        <p class="project-description">A comprehensive e-learning platform with course management, video lectures,and student progress tracking using NLP.</p>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <button class="btn btn-sm btn-outline-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal7">Case Study</button>
                            <div class="project-tech">
                                <span class="badge bg-light text-dark me-1">Bootstrap</span>
                                <span class="badge bg-light text-dark me-1">NLP</span>
                                <span class="badge bg-light text-dark">JavaScript</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
              <!-- Project 8 - Construction progress tracking using machine learning -->
            <div class="col-lg-4 col-md-6 project-item web ml" data-aos="fade-up" data-aos-delay="700">
                <div class="project-card">
                    <div class="project-img">
                        <img src="images/construction-1.jpg" alt="Educational Platform">
                        <span class="project-category">Web Application</span>
                        <div class="project-overlay">
                            <button class="btn btn-sm btn-light rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal8">View Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h4 class="project-title">Construction progress tracking using Machine Learning</h4>
                        <p class="project-description">This website continuously tracks the progress in construction detects wall cracks and also detects helmet detection along with budget tracking complete application for  construction purpose</p>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <button class="btn btn-sm btn-outline-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal8">Case Study</button>
                            <div class="project-tech">
                                <span class="badge bg-light text-dark me-1">Bootstrap</span>
                                <span class="badge bg-light text-dark me-1">ML</span>
                                <span class="badge bg-light text-dark">JavaScript</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Project Process -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-aos="fade-up">
                <h2>Our Project <span class="text-gradient">Process</span></h2>
                <p class="lead">How we turn your ideas into successful digital solutions.</p>
            </div>
        </div>
                
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="process-card text-center p-4 digital-flow">
                    <div class="process-icon mx-auto mb-4">
                        <i class="fas fa-comments text-primary fa-3x"></i>
                    </div>
                    <h4>1. Discovery & Planning</h4>
                    <p>We begin with a thorough consultation to understand your goals, requirements, and vision. Our team conducts research and creates a detailed project plan.</p>
                </div>
            </div>
                        
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="process-card text-center p-4 digital-flow">
                    <div class="process-icon mx-auto mb-4">
                        <i class="fas fa-pencil-ruler text-primary fa-3x"></i>
                    </div>
                    <h4>2. Design & Prototyping</h4>
                    <p>Our designers create wireframes and visual designs based on your requirements. We develop interactive prototypes for your review and feedback.</p>
                </div>
            </div>
                        
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="process-card text-center p-4 digital-flow">
                    <div class="process-icon mx-auto mb-4">
                        <i class="fas fa-code text-primary fa-3x"></i>
                    </div>
                    <h4>3. Development</h4>
                    <p>Our development team brings the designs to life, coding the frontend and backend components while ensuring quality and adherence to best practices.</p>
                </div>
            </div>
                        
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="process-card text-center p-4 digital-flow">
                    <div class="process-icon mx-auto mb-4">
                        <i class="fas fa-vial text-primary fa-3x"></i>
                    </div>
                    <h4>4. Testing & QA</h4>
                    <p>We conduct thorough testing to identify and fix any issues, ensuring that the final product is bug-free and performs optimally across all devices.</p>
                </div>
            </div>
                        
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="process-card text-center p-4 digital-flow">
                    <div class="process-icon mx-auto mb-4">
                        <i class="fas fa-rocket text-primary fa-3x"></i>
                    </div>
                    <h4>5. Deployment</h4>
                    <p>Once approved, we deploy your project to the live environment, ensuring a smooth transition and minimal downtime.</p>
                </div>
            </div>
                        
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="process-card text-center p-4 digital-flow">
                    <div class="process-icon mx-auto mb-4">
                        <i class="fas fa-headset text-primary fa-3x"></i>
                    </div>
                    <h4>6. Support & Maintenance</h4>
                    <p>We provide ongoing support and maintenance to ensure your digital solution remains up-to-date, secure, and performing at its best.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Project Modals -->
<!-- Modal 1 - MeritMinds -->
<div class="modal fade" id="projectModal1" tabindex="-1" aria-labelledby="projectModal1Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectModal1Label">MeritMinds Consultancy</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <img src="images/project-meritminds-detail.jpg" alt="MeritMinds Consultancy" class="img-fluid rounded-3 mb-3">
                        <div class="project-gallery">
                            <div class="row g-2">
                                <div class="col-4">
                                    <img src="images/meritminds-1.jpg" alt="MeritMinds Screenshot" class="img-fluid rounded-3">
                                </div>
                                <div class="col-4">
                                    <img src="images/meritminds-2.jpg" alt="MeritMinds Screenshot" class="img-fluid rounded-3">
                                </div>
                                <div class="col-4">
                                    <img src="images/meritminds-3.jpg" alt="MeritMinds Screenshot" class="img-fluid rounded-3">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>Project Overview</h5>
                        <p>MeritMinds is an educational consultancy helping students pursue higher education abroad. They needed a comprehensive website to showcase their services, provide information about universities and courses, and facilitate student applications.</p>
                        
                        <h5 class="mt-4">Challenge</h5>
                        <p>The client needed a user-friendly platform that would serve both as an informational resource and an application management system. They required a solution that could handle document uploads, track application status, and facilitate communication between consultants and students.</p>
                        
                        <h5 class="mt-4">Solution</h5>
                        <p>We developed a custom website with the following features:</p>
                        <ul>
                            <li>Responsive design for all devices</li>
                            <li>Comprehensive university and course database</li>
                            <li>Secure student application portal</li>
                            <li>Document upload and management system</li>
                            <li>Application tracking system</li>
                            <li>Admin dashboard for consultants</li>
                            <li>Blog section for educational resources</li>
                        </ul>
                        
                        <h5 class="mt-4">Technologies Used</h5>
                        <div class="d-flex flex-wrap">
                            <span class="badge bg-primary m-1">PHP</span>
                            <span class="badge bg-primary m-1">MySQL</span>
                            <span class="badge bg-primary m-1">JavaScript</span>
                            <span class="badge bg-primary m-1">jQuery</span>
                            <span class="badge bg-primary m-1">Bootstrap</span>
                            <span class="badge bg-primary m-1">AJAX</span>
                        </div>
                        
                        <h5 class="mt-4">Result</h5>
                        <p>The website has significantly improved MeritMinds' online presence and operational efficiency. Student applications increased by 40%, and the automated system reduced administrative workload by 60%.</p>
                        
                        <div class="mt-4">
                            <a href="https://meritminds.co.in" target="_blank" class="btn btn-gradient rounded-pill">Visit Website</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 2 - GunturProperties -->
<div class="modal fade" id="projectModal2" tabindex="-1" aria-labelledby="projectModal2Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectModal2Label">Guntur Properties</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <img src="images/project-gunturproperties-detail.jpg" alt="Guntur Properties" class="img-fluid rounded-3 mb-3">
                        <div class="project-gallery">
                            <div class="row g-2">
                                <div class="col-4">
                                    <img src="images/gunturproperties-1.jpg" alt="Guntur Properties Screenshot" class="img-fluid rounded-3">
                                </div>
                                <div class="col-4">
                                    <img src="images/gunturproperties-2.jpg" alt="Guntur Properties Screenshot" class="img-fluid rounded-3">
                                </div>
                                <div class="col-4">
                                    <img src="images/gunturproperties-3.jpg" alt="Guntur Properties Screenshot" class="img-fluid rounded-3">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>Project Overview</h5>
                        <p>Guntur Properties is a real estate platform that allows users to search, view, and post properties in Guntur, Andhra Pradesh. The client needed a modern, user-friendly website to streamline property transactions and improve market visibility.</p>
                        
                        <h5 class="mt-4">Challenge</h5>
                        <p>The real estate market in Guntur lacked a dedicated digital platform for property listings. The client wanted a solution that would make property search easier for buyers and provide a platform for sellers to showcase their properties with detailed information and visuals.</p>
                        
                        <h5 class="mt-4">Solution</h5>
                        <p>We developed a comprehensive real estate platform with the following features:</p>
                        <ul>
                            <li>Advanced property search with multiple filters</li>
                            <li>Interactive map integration</li>
                            <li>Property listing management</li>
                            <li>User account system</li>
                            <li>Property comparison tool</li>
                            <li>Inquiry and messaging system</li>
                            <li>Admin dashboard for content management</li>
                        </ul>
                        
                        <h5 class="mt-4">Technologies Used</h5>
                        <div class="d-flex flex-wrap">
                            <span class="badge bg-primary m-1">React.js</span>
                            <span class="badge bg-primary m-1">Node.js</span>
                            <span class="badge bg-primary m-1">Express</span>
                            <span class="badge bg-primary m-1">MongoDB</span>
                            <span class="badge bg-primary m-1">Google Maps API</span>
                            <span class="badge bg-primary m-1">AWS S3</span>
                        </div>
                        
                        <h5 class="mt-4">Result</h5>
                        <p>Since its launch, Guntur Properties has become the go-to platform for real estate in the region. The website has seen steady growth in user registrations and property listings, with an average of 30% monthly increase in traffic.</p>
                        
                        <div class="mt-4">
                            <a href="https://gunturproperties.com" target="_blank" class="btn btn-gradient rounded-pill">Visit Website</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal 3 - Smart HR -->
<div class="modal fade" id="projectModal3" tabindex="-1" aria-labelledby="projectModal3Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectModal3Label">Smart HR Attendance and Management System</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <img src="images/smart-hr-detail.jpg" alt="Smart HR System" class="img-fluid rounded-3 mb-3 w-100" style="height: 250px; object-fit: cover;">
                        <div class="project-gallery">
                            <div class="row g-2">
                                <div class="col-4">
                                    <img src="images/smart-hr-1.jpg" alt="Smart HR Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-4">
                                    <img src="images/smart-hr-2.jpg" alt="Smart HR Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-4">
                                    <img src="images/smart-hr-3.jpg" alt="Smart HR Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>Project Overview</h5>
                        <p>Smart HR is an advanced attendance and management system that leverages facial recognition technology and geo-fencing to automate employee attendance tracking. The system provides real-time monitoring and comprehensive HR management capabilities.</p>
                        
                        <h5 class="mt-4">Challenge</h5>
                        <p>Traditional attendance systems were prone to time theft and buddy punching. The client needed a solution that could ensure accurate attendance tracking while maintaining security and providing location-based verification for remote and field employees.</p>
                        
                        <h5 class="mt-4">Solution</h5>
                        <p>We developed an intelligent HR system with the following features:</p>
                        <ul>
                            <li>Facial recognition for secure attendance marking</li>
                            <li>Geo-fencing technology for location verification</li>
                            <li>Real-time manager alerts and notifications</li>
                            <li>Comprehensive employee dashboards</li>
                            <li>Automated report generation</li>
                            <li>Mobile-responsive interface</li>
                            <li>Integration with payroll systems</li>
                        </ul>
                        
                        <h5 class="mt-4">Technologies Used</h5>
                        <div class="d-flex flex-wrap">
                            <span class="badge bg-primary m-1">PHP</span>
                            <span class="badge bg-primary m-1">Bootstrap</span>
                            <span class="badge bg-primary m-1">MySQL</span>
                            <span class="badge bg-primary m-1">Machine Learning</span>
                            <!-- <span class="badge bg-primary m-1">OpenCV</span> -->
                            <span class="badge bg-primary m-1">JavaScript</span>
                        </div>
                        
                        <h5 class="mt-4">Result</h5>
                        <p>The system reduces attendance fraud by 95% and improved HR operational efficiency by 70%. Employee satisfaction increases due to the seamless and contactless attendance process.</p>
                        
                        <div class="mt-4">
                            <button class="btn btn-gradient rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal3">View Case Study</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 4 - Harvest Hub -->
<div class="modal fade" id="projectModal4" tabindex="-1" aria-labelledby="projectModal4Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectModal4Label">Harvest Hub Website</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <img src="images/harvesthub-detail.jpg" alt="Harvest Hub" class="img-fluid rounded-3 mb-3 w-100" style="height: 250px; object-fit: cover;">
                        <div class="project-gallery">
                            <div class="row g-2">
                                <div class="col-4">
                                    <img src="images/harvesthub-1.jpg" alt="Harvest Hub Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-4">
                                    <img src="images/harvesthub-2.jpg" alt="Harvest Hub Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-4">
                                    <img src="images/harvesthub-3.jpg" alt="Harvest Hub Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>Project Overview</h5>
                        <p>Harvest Hub is a revolutionary platform that connects farmers directly with customers, eliminating middlemen and ensuring fair prices for both parties. The platform uses smart recommendations to match produce with customer preferences.</p>
                        
                        <h5 class="mt-4">Challenge</h5>
                        <p>Farmers were getting low prices for their produce due to multiple intermediaries, while customers paid high prices for fresh produce. There was a need for a direct connection platform that could ensure quality, freshness, and fair pricing.</p>
                        
                        <h5 class="mt-4">Solution</h5>
                        <p>We developed a comprehensive marketplace platform with the following features:</p>
                        <ul>
                            <li>Direct farmer-to-customer marketplace</li>
                            <li>Smart recommendation system using ML</li>
                            <li>Quality verification and rating system</li>
                            <li>Secure payment gateway integration</li>
                            <li>Order tracking and delivery management</li>
                            <li>Farmer dashboard for inventory management</li>
                            <li>Customer preference learning system</li>
                        </ul>
                        
                        <h5 class="mt-4">Technologies Used</h5>
                        <div class="d-flex flex-wrap">
                            <span class="badge bg-primary m-1">PHP</span>
                            <span class="badge bg-primary m-1">Bootstrap</span>
                            <span class="badge bg-primary m-1">Machine Learning</span>
                            <span class="badge bg-primary m-1">MySQL</span>
                            <span class="badge bg-primary m-1">JavaScript</span>
                            <span class="badge bg-primary m-1">PayPal API</span>
                        </div>
                        
                        <h5 class="mt-4">Result</h5>
                        <p>The platform increases farmer income by 35% while reducing customer costs by 20%. Both farmers and customers can join the platform, facilitating direct trades.</p>
                        
                        <div class="mt-4">
                            <button class="btn btn-gradient rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal4">View Case Study</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 5 - Social Media Campaign -->
<div class="modal fade" id="projectModal5" tabindex="-1" aria-labelledby="projectModal5Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectModal5Label">Social Media Campaign</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <img src="images/project-marketing-detail.jpg" alt="Social Media Campaign" class="img-fluid rounded-3 mb-3 w-100" style="height: 250px; object-fit: cover;">
                        <div class="project-gallery">
                            <div class="row g-2">
                                <div class="col-4">
                                    <img src="images/marketing-1.jpg" alt="Marketing Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-4">
                                    <img src="images/marketing-2.jpg" alt="Marketing Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-4">
                                    <img src="images/marketing-3.jpg" alt="Marketing Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>Project Overview</h5>
                        <p>A comprehensive multi-platform social media marketing campaign designed to increase brand awareness, engagement, and conversions across Facebook, Instagram, and LinkedIn for a technology startup.</p>
                        
                        <h5 class="mt-4">Challenge</h5>
                        <p>The client had minimal social media presence and low engagement rates. They needed to establish a strong brand identity across multiple platforms while targeting different audience segments and achieving measurable ROI from social media investments.</p>
                        
                        <h5 class="mt-4">Solution</h5>
                        <p>We executed a strategic social media campaign with the following components:</p>
                        <ul>
                            <li>Platform-specific content strategy development</li>
                            <li>Audience segmentation and targeting</li>
                            <li>Creative content design and video production</li>
                            <li>Influencer collaboration and partnerships</li>
                            <li>A/B testing for ad optimization</li>
                            <li>Community management and engagement</li>
                            <li>Performance analytics and reporting</li>
                        </ul>
                        
                        <h5 class="mt-4">Platforms Used</h5>
                        <div class="d-flex flex-wrap">
                            <span class="badge bg-primary m-1">Facebook Ads</span>
                            <span class="badge bg-primary m-1">Instagram</span>
                            <span class="badge bg-primary m-1">LinkedIn</span>
                            <span class="badge bg-primary m-1">Google Analytics</span>
                            <span class="badge bg-primary m-1">Hootsuite</span>
                            <span class="badge bg-primary m-1">Canva Pro</span>
                        </div>
                        
                        <h5 class="mt-4">Result</h5>
                        <p>The campaign achieved a 200% increase in engagement, 150% growth in followers, and generated 300+ qualified leads. The client's brand awareness increased by 180% and conversion rates improved by 85%.</p>
                        
                        <div class="mt-4">
                            <button class="btn btn-gradient rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal5">View Case Study</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 6 - ResQpath -->
<div class="modal fade" id="projectModal6" tabindex="-1" aria-labelledby="projectModal6Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectModal6Label">ResQpath Mobile App</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <img src="images/resqpath-detail.jpg" alt="ResQpath App" class="img-fluid rounded-3 mb-3 w-100" style="height: 250px; object-fit: cover;">
                        <div class="project-gallery">
                            <div class="row g-2">
                                <div class="col-4">
                                    <img src="images/resqpath-1.jpg" alt="ResQpath Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-4">
                                    <img src="images/resqpath-2.jpg" alt="ResQpath Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-4">
                                    <img src="images/resqpath-3.jpg" alt="ResQpath Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>Project Overview</h5>
                        <p>ResQpath is a comprehensive safety mobile application designed specifically for solo travelers. It provides offline capabilities, multi-language support, and emergency features to ensure traveler safety in any situation.</p>
                        
                        <h5 class="mt-4">Challenge</h5>
                        <p>Solo travelers often face safety concerns, especially in unfamiliar locations with poor internet connectivity. Existing apps required constant internet connection and lacked comprehensive offline emergency features and multi-language support.</p>
                        
                        <h5 class="mt-4">Solution</h5>
                        <p>We developed a feature-rich mobile application with the following capabilities:</p>
                        <ul>
                            <li>Offline functionality for emergency situations</li>
                            <li>Multi-language support for global travelers</li>
                            <li>SOS button with one-tap emergency calling</li>
                            <li>Offline chatbot for travel assistance</li>
                            <li>Location sharing with emergency contacts</li>
                            <li>Offline maps and navigation</li>
                            <li>Emergency service locator (hospitals, police)</li>
                        </ul>
                        
                        <h5 class="mt-4">Technologies Used</h5>
                        <div class="d-flex flex-wrap">
                            <span class="badge bg-primary m-1">Java</span>
                            <span class="badge bg-primary m-1">Firebase</span>
                            <span class="badge bg-primary m-1">Google Maps API</span>
                            <span class="badge bg-primary m-1">SQLite</span>
                            <span class="badge bg-primary m-1">Android Studio</span>
                            <span class="badge bg-primary m-1">FCM</span>
                        </div>
                        
                        <h5 class="mt-4">Result</h5>
                        <p>The app can successfully assist travelers in 50+ countries and has been featured in travel safety blog recommendations.</p>
                        
                        <div class="mt-4">
                            <button class="btn btn-gradient rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal6">View Case Study</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 7 - Skill Next -->
<div class="modal fade" id="projectModal7" tabindex="-1" aria-labelledby="projectModal7Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectModal7Label">Online Learning Platform (Skill Next)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <img src="images/skillnext.jpg" alt="Skill Next Platform" class="img-fluid rounded-3 mb-3 w-100" style="height: 250px; object-fit: cover;">
                        <div class="project-gallery">
                            <div class="row g-2">
                                <div class="col-4">
                                    <img src="images/skillnext-1.jpg" alt="Skill Next Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-4">
                                    <img src="images/skillnext-2.jpg" alt="Skill Next Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-4">
                                    <img src="images/skillnext-3.jpg" alt="Skill Next Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>Project Overview</h5>
                        <p>Skill Next is a comprehensive e-learning platform that offers personalized learning experiences through AI-powered course recommendations, progress tracking, and natural language processing for enhanced student interaction.</p>
                        
                        <h5 class="mt-4">Challenge</h5>
                        <p>Traditional online learning platforms lacked personalization and intelligent feedback systems. Students needed a platform that could adapt to their learning pace, provide personalized recommendations, and offer intelligent progress tracking.</p>
                        
                        <h5 class="mt-4">Solution</h5>
                        <p>We developed an intelligent e-learning platform with the following features:</p>
                        <ul>
                            <li>AI-powered course recommendation system</li>
                            <li>NLP-based student progress analysis</li>
                            <li>Interactive video lectures with timestamps</li>
                            <li>Automated assignment grading</li>
                            <li>Personalized learning paths</li>
                            <li>Real-time collaboration tools</li>
                            <li>Comprehensive analytics dashboard</li>
                        </ul>
                        
                        <h5 class="mt-4">Technologies Used</h5>
                        <div class="d-flex flex-wrap">
                            <span class="badge bg-primary m-1">Bootstrap</span>
                            <span class="badge bg-primary m-1">NLP</span>
                            <span class="badge bg-primary m-1">JavaScript</span>
                            <span class="badge bg-primary m-1">Python</span>
                            <span class="badge bg-primary m-1">TensorFlow</span>
                            <span class="badge bg-primary m-1">MySQL</span>
                        </div>
                        
                        <h5 class="mt-4">Result</h5>
                        <p>The platform can enroll students with a 92% course completion rate. Student satisfaction scores increases by 60%, and learning efficiency improves by 45% compared to traditional methods.</p>
                        
                        <div class="mt-4">
                            <button class="btn btn-gradient rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal7">View Case Study</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 8 - Construction Progress Tracking -->
<div class="modal fade" id="projectModal8" tabindex="-1" aria-labelledby="projectModal8Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectModal8Label">Construction Progress Tracking using Machine Learning</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <img src="images/construction.png" alt="Construction Tracking" class="img-fluid rounded-3 mb-3 w-100" style="height: 250px; object-fit: cover;">
                        <div class="project-gallery">
                            <div class="row g-2">
                                <div class="col-4">
                                    <img src="images/construction-1.jpg" alt="Construction Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-4">
                                    <img src="images/construction-2.jpg" alt="Construction Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-4">
                                    <img src="images/construction-3.jpg" alt="Construction Screenshot" class="img-fluid rounded-3 w-100" style="height: 80px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>Project Overview</h5>
                        <p>An intelligent construction management system that uses machine learning and computer vision to monitor construction progress, detect safety violations, identify structural defects, and manage project budgets in real-time.</p>
                        
                        <h5 class="mt-4">Challenge</h5>
                        <p>Construction projects often face delays, safety issues, and budget overruns due to lack of real-time monitoring. Manual inspection was time-consuming and prone to human error, leading to missed defects and safety violations.</p>
                        
                        <h5 class="mt-4">Solution</h5>
                        <p>We developed an AI-powered construction monitoring system with the following features:</p>
                        <ul>
                            <li>Automated progress tracking using computer vision</li>
                            <li>Wall crack detection using ML algorithms</li>
                            <li>Safety helmet detection for worker safety</li>
                            <li>Real-time budget tracking and alerts</li>
                            <li>Drone integration for aerial monitoring</li>
                            <li>Automated progress reports generation</li>
                            <li>Project timeline optimization</li>
                        </ul>
                        
                        <h5 class="mt-4">Technologies Used</h5>
                        <div class="d-flex flex-wrap">
                            <span class="badge bg-primary m-1">Bootstrap</span>
                            <span class="badge bg-primary m-1">Machine Learning</span>
                            <span class="badge bg-primary m-1">JavaScript</span>
                            <!-- <span class="badge bg-primary m-1">OpenCV</span> -->
                            <span class="badge bg-primary m-1">TensorFlow</span>
                            <span class="badge bg-primary m-1">Python</span>
                        </div>
                        
                        <h5 class="mt-4">Result</h5>
                        <p>The system reduced project delays by 40%, improved safety compliance by 85%, and decreased structural defect incidents by 60%. Construction companies using the platform report 25% cost savings and improved project delivery times.</p>
                        
                        <div class="mt-4">
                            <button class="btn btn-gradient rounded-pill" data-bs-toggle="modal" data-bs-target="#projectModal8">View Case Study</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Other Project Modals (3-8) - Similar structure as above and images are named as "for project 3-> smart-hr-1.jpg", "smart-hr-2.jpg.jpg", etc.for all other projects  -->
<!-- These would be completed with actual content for each project -->

<!-- CTA Section -->
<section class="cta-section py-5 bg-gradient-primary text-custom text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <h2 class="mb-4">Ready to Start Your Project?</h2>
                <p class="lead mb-4">Let's discuss how we can turn your idea into a successful digital solution.</p>
                <a href="contact.php" class="btn btn-light btn-lg rounded-pill">Get a Free Consultation</a>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<!-- JavaScript for Project Filtering -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const projectItems = document.querySelectorAll('.project-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            const filterValue = this.getAttribute('data-filter');
            
            projectItems.forEach(item => {
                if (filterValue === 'all') {
                    item.style.display = 'block';
                } else if (item.classList.contains(filterValue)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
                
                // Add fadeIn animation
                setTimeout(() => {
                    if (item.style.display === 'block') {
                        item.classList.add('fadeIn');
                    }
                }, 50);
                
                setTimeout(() => {
                    item.classList.remove('fadeIn');
                }, 500);
            });
        });
    });
});
</script>
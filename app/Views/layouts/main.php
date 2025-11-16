<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta content="Brighton Holdings, Brighton Biji, Brighton, Mereani Bawa, Fiji Builders,Ulai Baivatu" name="keywords">
    <meta content="Brighton Holdings was established in October 2005 with the vision of creating a fully integrated and self-reliant business ecosystem. From architectural conception with Clearview Architects to construction by Boutique Builders, and complemented by the interior finishes of Furniture Nests, we control the entire project lifecycle. This integrated approach is further strengthened by the logistical support of South Island Shipping Services and the strategic growth driven by Baivatu Investment, ensuring exceptional quality and seamless service for our clients." name="description">

    <!-- Favicon -->
    <link href="<?php echo base_url('favicon.ico'); ?>" rel="icon">

    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/owl.theme.default.min.css">
    <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <title>Brigton Holdings Pte Limited</title>
    
    <style>
        .floating-btn-container {
            position: fixed;
            right: 30px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
        }
        
        .floating-btn {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
        }
        
        .floating-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }
        
        .floating-btn i {
            color: white;
            font-size: 24px;
            transition: transform 0.3s ease;
        }
        
        .floating-btn.active i {
            transform: rotate(45deg);
        }
        
        .share-options {
            position: absolute;
            top: 50%;
            right: 70px;
            transform: translateY(-50%);
            background: white;
            border-radius: 50px;
            padding: 10px 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
            z-index: 1;
        }
        
        .share-options.active {
            opacity: 1;
            visibility: visible;
            right: 80px;
        }
        
        .share-option {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .share-option:hover {
            transform: translateY(-3px);
        }
        
        .share-option.facebook {
            background: #3b5998;
        }
        
        .share-option.twitter {
            background: #1da1f2;
        }
        
        .share-option.linkedin {
            background: #0077b5;
        }
        
        .share-option.whatsapp {
            background: #25d366;
        }
        
        .share-option.print {
            background: #555;
        }
        
        .share-option i {
            color: white;
            font-size: 18px;
        }
        
        .toast {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 12px 24px;
            border-radius: 30px;
            font-size: 14px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1001;
        }
        
        .toast.active {
            opacity: 1;
            visibility: visible;
        }
        
        @media (max-width: 768px) {
            .floating-btn-container {
                right: 20px;
            }
            
            .share-options {
                flex-direction: column;
                padding: 20px 10px;
                right: 70px;
            }
            
            .share-option {
                margin: 5px 0;
            }
            
            .share-options.active {
                right: 80px;
            }
        }
        
        @media print {
          .floating-btn-container, .floating-btn, .fixed-button, .sticky-element {
            display: none !important;
          }
        }
        
        
        .rolling-text-container {
            width: 100%;
            overflow: hidden;
            background-color: #be1e2d;
            color: white;
            padding: 15px 0;
            margin: 0px;
            position: relative;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .rolling-text {
            display: inline-block;
            white-space: nowrap;
            animation: roll 20s linear infinite;
            font-size: 1.5rem;
            font-weight: 600;
            padding-left: 100%;
        }
        
        @keyframes roll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-100%);
            }
        }
        
    
        .card-icon {
            font-size: 2.2rem;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
    </style>
</head>

<body data-bs-spy="scroll" data-bs-target=".navbar" data-bs-offset="70">


    <!-- TOP NAV -->
    <div class="top-nav" id="home">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-auto">
                    <p> <i class='bx bxs-envelope'></i> info@brightonholdings.com.fj</p>
                    <p> <i class='bx bxs-phone-call'></i>+679 9925621</p>
                </div>
                <div class="col-auto social-icons">
                    <a href="https://www.facebook.com/ClearviewArch/"><i class='bx bxl-facebook'></i></a>
                    <!--a href="#"><i class='bx bxl-twitter'></i></a>
                    <a href="#"><i class='bx bxl-instagram'></i></a>
                    <a href="#"><i class='bx bxl-pinterest'></i></a-->
                </div>
            </div>
        </div>
    </div>

    <!-- BOTTOM NAV -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#"><img src="<?php echo base_url(); ?>assets/img/logo-small.png" style="height:50px;"><!--span class="dot">.</span--></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php if($active_page == 'home'){echo 'active';} ?>" href="<?php echo base_url(); ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($active_page == 'about'){echo 'active';} ?>" href="<?= base_url() ?>about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($active_page == 'services'){echo 'active';} ?>" href="<?= base_url() ?>services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($active_page == 'portfolio'){echo 'active';} ?>" href="<?= base_url() ?>portfolio">Portfolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($active_page == 'team'){echo 'active';} ?>" href="<?= base_url() ?>team">Team</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($active_page == 'home'){echo 'active';} ?>" href="<?= base_url() ?>webmail" target="_blank">Webmail</a>
                    </li>
                    <!--li class="nav-item">
                        <a class="nav-link" href="#blog">Current</a>
                    </li-->
                </ul>
                <a href="<?php echo base_url(); ?>contact" class="btn btn-brand ms-lg-3">Contact</a>
            </div>
        </div>
    </nav>
    
    <!-- Floating button -->
    <div class="floating-btn-container">
        <div class="floating-btn" id="floatingBtn">
            <i class="fas fa-plus"></i>
        </div>
        <div class="share-options" id="shareOptions">
            <div class="share-option facebook" title="Share on Facebook">
                <i class="fab fa-facebook-f"></i>
            </div>
            <div class="share-option twitter" title="Share on Twitter">
                <i class="fab fa-twitter"></i>
            </div>
            <div class="share-option linkedin" title="Share on LinkedIn">
                <i class="fab fa-linkedin-in"></i>
            </div>
            <div class="share-option whatsapp" title="Share on WhatsApp">
                <i class="fab fa-whatsapp"></i>
            </div>
            <div class="share-option print" title="Print Page">
                <i class="fas fa-print"></i>
            </div>
        </div>
    </div>

    <!-- Begin: Load View -->
					
    <?php 
        if(isset($_view) && $_view){
            echo view($_view);
        }
    ?> 
    <!-- End: Load View -->
    
    <div class="tapa-banner"></div>

    <footer>
        <div class="footer-top text-center">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                    <img src="<?php echo base_url(); ?>assets/img/logo-white-small.png">
                        <h4 class="navbar-brand"></h4>
                        <p>We specialize in identifying and nurturing high-potential businesses, leveraging our deep industry expertise to drive long-term growth and value creation.</p>
                        <div class="col-auto social-icons">
                            <a href="https://www.facebook.com/ClearviewArch/"><i class='bx bxl-facebook'></i></a>
                            <!--a href="#"><i class='bx bxl-twitter'></i></a>
                            <a href="#"><i class='bx bxl-instagram'></i></a>
                            <a href="#"><i class='bx bxl-pinterest'></i></a-->
                        </div>
                        <div class="col-auto conditions-section">
                            <a href="<?php echo base_url(); ?>privacy">privacy</a>
                            <a href="<?php echo base_url(); ?>term">terms</a>
                            <!--a href="#">disclaimer</i></a-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom text-center">
            <p class="mb-0">Copyright &copy; <?php echo date("Y"); ?>. All rights Reserved</p> Developed By <a href="https://www.baleicoqe.com" target="_blank" style="text-decoration:none;color:#fff;">Pio Baleicoqe</a>
        </div>
    </footer>
    
    <!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header border-0 position-absolute top-0 end-0 z-3">
                <button type="button" class="btn-close bg-white rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="container-fluid">
                    <div class="row gy-4">
                        <div class="col-lg-4 col-sm-12 bg-cover"
                            style="background-image: url(https://brightonholdings.com.fj/assets/img/c2.jpg); min-height:300px;">
                            <div></div>
                        </div>
                        <div class="col-lg-8">
                            <form id="contactForm" class="p-lg-5 col-12 row g-3" novalidate>
                                <div>
                                    <h1>Get in touch</h1>
                                    <p>Feel free to contact us and we will get back to you as soon as possible</p>
                                </div>
                                <div class="col-lg-6">
                                    <label for="firstName" class="form-label">First name *</label>
                                    <input type="text" class="form-control" placeholder="Jon" id="firstName" name="firstName" required>
                                    <div class="invalid-feedback">
                                        Please provide your first name (min. 2 characters).
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <label for="lastName" class="form-label">Last name *</label>
                                    <input type="text" class="form-control" placeholder="Doe" id="lastName" name="lastName" required>
                                    <div class="invalid-feedback">
                                        Please provide your last name (min. 2 characters).
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="email" class="form-label">Email address *</label>
                                    <input type="email" class="form-control" placeholder="Johndoe@example.com" id="email" name="email" required>
                                    <div class="invalid-feedback">
                                        Please provide a valid email address.
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message *</label>
                                    <textarea name="message" placeholder="This is looking great and nice." class="form-control" id="message" rows="4" required></textarea>
                                    <div class="invalid-feedback">
                                        Please enter your message (min. 10 characters).
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-brand">
                                        <span class="submit-text">Send Message</span>
                                        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>








    <script src="<?php echo base_url(); ?>assets/js/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/owl.carousel.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/app.js"></script>
</body>

</html>

 <script>

    const floatingBtn = document.getElementById('floatingBtn');
    const shareOptions = document.getElementById('shareOptions');
    const toast = document.getElementById('toast');
    
    // Toggle share options
    floatingBtn.addEventListener('click', () => {
        floatingBtn.classList.toggle('active');
        shareOptions.classList.toggle('active');
    });
    
    // Social media sharing functions
    document.querySelector('.facebook').addEventListener('click', () => {
        const url = encodeURIComponent(window.location.href);
        const title = encodeURIComponent(document.title);
        window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, 'facebook-share-dialog', 'width=800,height=600');
        showToast('Sharing on Facebook...');
    });
    
    document.querySelector('.twitter').addEventListener('click', () => {
        const url = encodeURIComponent(window.location.href);
        const text = encodeURIComponent(document.title);
        window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, 'twitter-share-dialog', 'width=800,height=600');
        showToast('Sharing on Twitter...');
    });
    
    document.querySelector('.linkedin').addEventListener('click', () => {
        const url = encodeURIComponent(window.location.href);
        window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, 'linkedin-share-dialog', 'width=800,height=600');
        showToast('Sharing on LinkedIn...');
    });
    
    document.querySelector('.whatsapp').addEventListener('click', () => {
        const url = encodeURIComponent(window.location.href);
        const text = encodeURIComponent(document.title);
        window.open(`https://api.whatsapp.com/send?text=${text}%20${url}`, 'whatsapp-share-dialog', 'width=800,height=600');
        showToast('Sharing on WhatsApp...');
    });
    
    // Print function
    document.querySelector('.print').addEventListener('click', () => {
        window.print();
        showToast('Opening print dialog...');
    });
    
    // Toast notification function
    function showToast(message) {
        toast.textContent = message;
        toast.classList.add('active');
        
        setTimeout(() => {
            toast.classList.remove('active');
        }, 3000);
    }
    
    // Close share options when clicking outside
    document.addEventListener('click', (e) => {
        if (!floatingBtn.contains(e.target) && !shareOptions.contains(e.target)) {
            floatingBtn.classList.remove('active');
            shareOptions.classList.remove('active');
        }
    });
    
    //rolling text
    // Improved rolling text without duplication
    window.addEventListener('load', () => {
        const rollingText = document.getElementById('rollingText');
        const container = document.querySelector('.rolling-text-container');
        
        // Calculate appropriate speed based on text length
        const textWidth = rollingText.scrollWidth;
        const duration = Math.max(8, textWidth / 100); // Minimum 20 seconds, adjust division for speed
        
        // Apply the calculated duration
        rollingText.style.animationDuration = duration + 's';
        
        // Optional: Pause on hover for better readability
        container.addEventListener('mouseenter', () => {
            rollingText.style.animationPlayState = 'paused';
        });
        
        container.addEventListener('mouseleave', () => {
            rollingText.style.animationPlayState = 'running';
        });
    });
</script>

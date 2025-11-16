<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    :root {
        --primary-color: #6c63ff;
        --secondary-color: #4a44b5;
        --accent-color: #ff6584;
        --light-bg: #f8f9fa;
        --dark-text: #2d3748;
    }
    
    .section-title {
        position: relative;
        margin-bottom: 2rem;
        font-weight: 700;
        color: var(--primary-color);
    }
    
    .section-title:after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(to right, var(--primary-color), var(--accent-color));
        border-radius: 2px;
    }
    
    .fancy-list {
        list-style: none;
        padding-left: 0;
    }
    
    .fancy-list li {
        position: relative;
        padding: 15px 0 15px 60px;
        margin-bottom: 10px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .fancy-list li:hover {
        background-color: rgba(108, 99, 255, 0.05);
        transform: translateX(5px);
    }
    
    .fancy-list li:before {
        content: '\f00c'; /* Font Awesome checkmark icon */
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 40px;
        height: 40px;
        background-color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        font-size: 16px;
    }
    
    .fancy-list li:nth-child(1):before {
        background: linear-gradient(135deg, #6c63ff, #4a44b5);
    }
    
    .fancy-list li:nth-child(2):before {
        background: linear-gradient(135deg, #ff6584, #e04e6d);
    }
    
    .fancy-list li:nth-child(3):before {
        background: linear-gradient(135deg, #36d1dc, #5b86e5);
    }
    
    .fancy-list li:nth-child(4):before {
        background: linear-gradient(135deg, #ff9a9e, #fad0c4);
    }
    
    .fancy-list li:nth-child(5):before {
        background: linear-gradient(135deg, #a8ff78, #78ffd6);
    }
    
    .fancy-list li:nth-child(6):before {
        background: linear-gradient(135deg, #ffd89b, #19547b);
    }
    
    .content-box {
        background-color: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        height: 100%;
        transition: transform 0.3s ease;
    }
    
    .content-box:hover {
        transform: translateY(-5px);
    }
    
    .icon-box {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        font-size: 28px;
        color: white;
    }
    
    .icon-1 {
        background: linear-gradient(135deg, #6c63ff, #4a44b5);
    }
    
    .icon-2 {
        background: linear-gradient(135deg, #ff6584, #e04e6d);
    }
    
    .highlight {
        background: linear-gradient(120deg, rgba(108, 99, 255, 0.1) 0%, rgba(108, 99, 255, 0.1) 100%);
        background-repeat: no-repeat;
        background-size: 100% 20%;
        background-position: 0 90%;
    }
    
    @media (max-width: 768px) {
        .content-box {
            margin-bottom: 30px;
        }
    }
</style>

<!-- Page Header Start -->
<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <h1 class="display-1 text-white animated slideInDown">Portfolio</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb text-uppercase mb-0">
                <li class="breadcrumb-item"><a class="text-white" href="<?php echo base_url(); ?>">Home</a></li>
                <li class="breadcrumb-item text-primary active" aria-current="page">Portfolio</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<div class="tapa-banner"></div>

<section id="about">
    <div class="container">
        <div class="row justify-content-center">
            
            <div class="row">
                <div class="col-12">
                    <div class="intro">
                        <h6>Our Portfolio</h6>
                        <h1>A curated collection of our most impactful work, demonstrating our expertise in delivering successful solutions for our clients.</h1>
                        
                    </div>
                    <p class="mx-auto" style="text-align:center;">Brighton Holdings Fiji Pte Limited brings over a decade of extensive experience in Fiji's construction sector, specializing in the Design and Build delivery model. Our diverse portfolio showcases a successful track record in both civil works and building construction.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-12">
                    <h4 class="text-center">The List Below Is All Design Build Projects Completed And Current</h4>
                    <p class="text-center">Labasa Hospital A&E Unit Funded by KOICA with Jaduram Industries completed in 2008. - Cost $1.85million</p>
                </div>
                <div class="col-lg-4 col-md-6">
                    <img src="<?php echo base_url(); ?>assets/img/p1.jpg" style="border:solid 4px #c0392b;" alt="">
                </div>
                <div class="col-lg-4 col-md-6">
                    <img src="<?php echo base_url(); ?>assets/img/p2.jpg" style="border:solid 4px #c0392b;" alt="">
                </div>
                <div class="col-lg-4 col-md-6"> 
                    <img src="<?php echo base_url(); ?>assets/img/p3.jpg" style="border:solid 4px #c0392b;" alt="">
                </div>
            </div>
            
            <div class="row align-items-stretch" style="margin-top:50px;">
                <!-- Left Column -->
                <div class="col-lg-6 mb-4">
                    <div class="content-box">
                        <ul class="fancy-list">
                            <li>
                                <p class="mb-0">Oceanview Motel now known as WASAWASA HOTEL owned by Nirmala Holdings $2.4 million completed in 2018.</p>
                            </li>
                            <li>
                                <p class="mb-0">Tavua Secondary School, Classroom Block – $81k. completed 2018.</p>
                            </li>
                            <li>
                                <p class="mb-0">Various works for Basden College in New Town, Nasinu – $100k Retaining wall /Classroom renovations. Completed 2020.</p>
                            </li>
                            <li>
                                <p class="mb-0">Oneta Resort, Ono Is, Kadavu –approximately 2 years of work on a labor contract from 2018 to March 2020. $ 1.5 million - New Main Bure, Dive center, Spa Bure, 2 #Villas, outdoor showers, Outdoor decking & Bure.</p>
                            </li>
                            <li>
                                <p class="mb-0">Sairusi Naivaluwaqa Residence, Koronivia – $204k completed 2019.</p>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="col-lg-6 mb-4">
                    <div class="content-box">
                        <ul class="fancy-list">
                            <li>
                                <p class="mb-0">Marcopolo Holdings Limited Phase 3 – Garden City project $ 12 million – started off the construction work for the client and established a construction team before the client took over for a self-build project which was successfully completed in 2020.</p>
                            </li>
                            <li>
                                <p class="mb-0">Jone Tuitavua Residence, Vusuya – $103k Completed 2018.</p>
                            </li>
                            <li>
                                <p class="mb-0">Various Works for Bishop Kempthorne Memorial Primary School – a total of $267k classroom renovation, Boundary Fence, computer lab, Library, Office fit out, and overall Painting works. From 2018 to 2022.</p>
                            </li>
                            <li>
                                <p class="mb-0">Nawalowalo Residence, Vusuya, Tailevu – $189k completed 2017.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <img src="<?php echo base_url(); ?>assets/img/p4.jpg" style="border:solid 4px #c0392b;" alt="">
                </div>
                <div class="col-lg-3 col-md-6">
                    <img src="<?php echo base_url(); ?>assets/img/p5.jpg" style="border:solid 4px #c0392b;" alt="">
                </div>
                <div class="col-lg-3 col-md-6"> 
                    <img src="<?php echo base_url(); ?>assets/img/p6.jpg" style="border:solid 4px #c0392b;" alt="">
                </div>
                <div class="col-lg-3 col-md-6"> 
                    <img src="<?php echo base_url(); ?>assets/img/p7.jpg" style="border:solid 4px #c0392b;" alt="">
                </div>
            </div>
            
            <div class="row align-items-stretch" style="margin-top:50px;">
                <!-- Left Column -->
                <div class="col-lg-4 mb-4">
                    <div class="content-box">
                        <ul class="fancy-list">
                            <li>
                                <p class="mb-0">Filipo Tarakinikini Residence, Paintings - $15k completed 2019.</p>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="col-lg-4 mb-4">
                    <div class="content-box">
                        <ul class="fancy-list">
                            <li>
                                <p class="mb-0">Pacific Energy Renovation at Drasa Avenue, Lautoka – $220k completed in 2020.</p>
                            </li>
                        </ul>
                    </div>
                </div>
                
                
                <!-- Right Column -->
                <div class="col-lg-4 mb-4">
                    <div class="content-box">
                        <ul class="fancy-list">
                            <li>
                                <p class="mb-0">Pacific Energy Nabua Column Cladding - $45k Completed 2021.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <img src="<?php echo base_url(); ?>assets/img/p8.jpg" style="border:solid 4px #c0392b;" alt="">
                </div>
                <div class="col-lg-4 col-md-6">
                    <img src="<?php echo base_url(); ?>assets/img/p9.jpg" style="border:solid 4px #c0392b;" alt="">
                </div>
                <div class="col-lg-4 col-md-6"> 
                    <img src="<?php echo base_url(); ?>assets/img/p10.jpg" style="border:solid 4px #c0392b;" alt="">
                </div>
            </div>
            
            <div class="row align-items-stretch" style="margin-top:50px;">
                <!-- Left Column -->
                <div class="col-lg-6 mb-4">
                    <div class="content-box">
                        <ul class="fancy-list">
                            <li>
                                <p class="mb-0">Re-roofing of the Anglican Cathedral, Suva Phase 1 – $152k Completed 2021.</p>
                            </li>
                            <li>
                                <p class="mb-0">Airport Fiji Generator Shed 2 # Nausori – 22k Completed 2022.</p>
                            </li>
                            <li>
                                <p class="mb-0">Hollis Tuivaga Apartment at Maqbool, Nadera – $400k Completed 2023.</p>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="col-lg-6 mb-4">
                    <div class="content-box">
                        <ul class="fancy-list">
                            <li>
                                <p class="mb-0">Construction of 40# PEWS for Nakasaleka Methodist Church – $25k Completed 2022.</p>
                            </li>
                            <li>
                                <p class="mb-0">Sigatoka Pacific Energy Cashier counter and interior works – 30k Completed in 2022.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <img src="<?php echo base_url(); ?>assets/img/p11.jpg" style="border:solid 4px #c0392b;" alt="">
                </div>
                <div class="col-lg-4 col-md-6">
                    <img src="<?php echo base_url(); ?>assets/img/p12.jpg" style="border:solid 4px #c0392b;" alt="">
                </div>
                <div class="col-lg-4 col-md-6"> 
                    <img src="<?php echo base_url(); ?>assets/img/p13.jpg" style="border:solid 4px #c0392b;" alt="">
                </div>
            </div>
            
            <div class="row align-items-stretch" style="margin-top:50px;">
                <!-- Left Column -->
                <div class="col-lg-6 mb-4">
                    <div class="content-box">
                        <ul class="fancy-list">
                            <li>
                                <p class="mb-0">Josivini’s Residence at Rokara, Tacirua – $160k Completed 2022.</p>
                            </li>
                            <li>
                                <p class="mb-0">Re-roofing of the Anglican Cathedral, Suva Phase 2 – $122k Completed 2023.</p>
                            </li>
                            <li>
                                <p class="mb-0">Capt. Jimilai Baledrokadroka’s Residence, Waqadra, Nadi - $440K current.</p>
                            </li>
                            <li>
                                <p class="mb-0">Vanuabalavu Visions Limited Complex, Nasese, Suva – $1.8 million current.</p>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="col-lg-6 mb-4">
                    <div class="content-box">
                        <ul class="fancy-list">
                            <li>
                                <p class="mb-0">Serea Methodist Church – $798K the project progress depends on the availability of funds. Work left is the ceilings, electrical, finishing to the inside, and verandah. Next fundraising in Oct 2023 to complete the project..</p>
                            </li>
                            <li>
                                <p class="mb-0">LDS Church College Security Booth, Tamavua – $42k completed 2023.</p>
                            </li>
                            <li>
                                <p class="mb-0">Davuilevu Theological College Two Storey Classroom block – $ 1 million current.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            
        </div>
    </div>
</section>
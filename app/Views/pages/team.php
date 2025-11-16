<style>
    .team-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        margin-bottom: 30px;
        border: none;
    }
    
    .team-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    
    .card-header-custom {
        background: linear-gradient(135deg, #3498db 0%, #2c3e50 100%);
        padding: 25px 20px;
        text-align: center;
        color: white;
        border-bottom: none;
    }
    
    .profile-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid rgba(255, 255, 255, 0.3);
        margin: 0 auto 15px;
    }
    
    .member-name {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .member-designation {
        font-size: 1rem;
        opacity: 0.9;
        margin-bottom: 5px;
    }
    
    .member-experience {
        display: inline-block;
        background-color: rgba(255, 255, 255, 0.2);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        margin-top: 8px;
    }
    
    .card-body-custom {
        padding: 25px;
    }
    
    .roles-title {
        font-size: 1.1rem;
        color: #2c3e50;
        margin-bottom: 15px;
        font-weight: 600;
        border-bottom: 1px solid #eee;
        padding-bottom: 8px;
    }
    
    .roles-list {
        list-style-type: none;
        padding-left: 0;
        margin-bottom: 0;
    }
    
    .role-item {
        padding: 8px 0;
        display: flex;
        align-items: flex-start;
    }
    
    .role-icon {
        color: #3498db;
        margin-right: 10px;
        font-size: 0.9rem;
        margin-top: 5px;
        flex-shrink: 0;
    }
    
    .role-text {
        color: #555;
        line-height: 1.5;
    }
    
    .section-title {
        text-align: center;
        margin-bottom: 50px;
        color: #2c3e50;
        font-weight: 700;
    }
    
    .section-title:after {
        content: '';
        display: block;
        width: 80px;
        height: 4px;
        background: linear-gradient(to right, #3498db, #2c3e50);
        margin: 15px auto 0;
        border-radius: 2px;
    }
    
    /* New styles for toggle functionality */
    .role-item.hidden {
        display: none;
    }
    
    .toggle-roles-btn {
        background: #3498db;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 15px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .toggle-roles-btn:hover {
        background: #2980b9;
        transform: translateY(-2px);
    }
    
    .toggle-roles-btn i {
        transition: transform 0.3s ease;
    }
    
    .toggle-roles-btn.expanded i {
        transform: rotate(90deg);
    }
    
    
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

<?php include 'rolling_text.php'; ?>

<!-- Page Header Start -->
<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <h1 class="display-1 text-white animated slideInDown">Team</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb text-uppercase mb-0">
                <li class="breadcrumb-item"><a class="text-white" href="<?php echo base_url(); ?>">Home</a></li>
                <li class="breadcrumb-item text-primary active" aria-current="page">Team</li>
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
                        <h6>Our Team</h6>
                        <h1>The Engine of Excellence: Driving Growth at Brighton Holdings</h1>
                    </div>
                     <p class="mx-auto" style="text-align:center;">Ultimately, the sustained success and competitive advantage of Brighton Holdings Fiji Limited are fundamentally derived from the collective expertise and synergistic success of its team, as their deep-seated knowledge of the Fijian and international markets, honed through local experience and collaboration, transforms into an organizational capability that drives strategic innovation and operational excellence. It is this team's proficiency that enables the adept navigation of the region's unique economic landscape, the anticipation of sector-specific shifts, and the consistent execution of high-quality, locally-attuned investments and services, thereby building a reputation for reliability and acumen that attracts both global partners and top domestic talent. This creates a self-reinforcing cycle of achievement where the team's proven track record not only secures immediate business outcomes but also cultivates a resilient and adaptive corporate culture, ensuring Brighton Holdings is not merely reacting to the marketplace but is actively shaping the future of enterprise in Fiji and beyond.</p>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Team Member 1 -->
            <div class="col-md-4">
                <div class="team-card">
                    <div class="card-header-custom">
                        <img src="<?php echo base_url(); ?>assets/img/default_profile_male.jpg" alt="" class="profile-img">
                        <h3 class="member-name">Ulaiasi Baivatu</h3>
                        <p class="member-designation">Architect | Project Manager</p>
                        <span class="member-experience">30 Years Experience</span>
                    </div>
                    <div class="card-body-custom">
                        <h4 class="roles-title">Key Responsibilities</h4>
                        <ul class="roles-list" id="roles-1">
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Overall Project Planning, Coordination & Execution and oversee the entire projects</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Manage the Budget and Schedule</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Communicate with Stakeholders, and ensure that project Goals are achieved</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">The Project Architect is responsible for creating the project's design including the drawings, specifications, and aesthetic elements. Work closely with the client to understand their requirement and translate them into a feasible design</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Overall Management of BHPL</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Administrations</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Designer from the initial stage according to the brief by a Financial/Commercial Advisor</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Quality Assurance plan</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Environmental Management</span>
                            </li>
                        </ul>
                        <button class="toggle-roles-btn" data-target="roles-1">
                            <span>See More</span>
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Team Member 2 -->
            <div class="col-md-4">
                <div class="team-card">
                    <div class="card-header-custom">
                        <img src="<?php echo base_url(); ?>assets/img/default_profile_male.jpg" alt="" class="profile-img">
                        <h3 class="member-name">Iliease Batau</h3>
                        <p class="member-designation">Graduate Architect | Project Manager</p>
                        <span class="member-experience">15 Years Experience</span>
                    </div>
                    <div class="card-body-custom">
                        <h4 class="roles-title">Key Responsibilities</h4>
                        <ul class="roles-list" id="roles-2">
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Support the Project Architect and Project Manager role</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Oversee Overall Project with Struct Engineer & Services Engineer</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Architectural Documentation QA</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Site Meeting Attendance</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Site inspections and Quality Checks</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Stakeholder Meeting Attendance</span>
                            </li>
                        </ul>
                        <button class="toggle-roles-btn" data-target="roles-2">
                            <span>See More</span>
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Team Member 3 -->
            <div class="col-md-4">
                <div class="team-card">
                    <div class="card-header-custom">
                        <img src="<?php echo base_url(); ?>assets/img/default_profile_female.jpg" alt="Emma Rodriguez" class="profile-img">
                        <h3 class="member-name">Mereani Bawa</h3>
                        <p class="member-designation">General Manager | Administrator</p>
                        <span class="member-experience">15 Years Experience</span>
                    </div>
                    <div class="card-body-custom">
                        <h4 class="roles-title">Key Responsibilities</h4>
                        <ul class="roles-list" id="roles-3">
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Project Administrations in terms of Employment, HR</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Liaising with subcontractors' prices, engagements, and scope</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Management and quality assurance</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Oversee the Construction Team AND ensure that the Project systems functions and individuals play their roles within the team</span>
                            </li>
                        </ul>
                        <!-- No button needed for this team member as they only have 4 responsibilities -->
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <!-- Team Member 1 -->
            <div class="col-md-4">
                <div class="team-card">
                    <div class="card-header-custom">
                        <img src="<?php echo base_url(); ?>assets/img/default_profile_male.jpg" alt="" class="profile-img">
                        <h3 class="member-name">Viliame Verebula</h3>
                        <p class="member-designation">Construction Manager</p>
                        <span class="member-experience">19 Years Experience</span>
                    </div>
                    <div class="card-body-custom">
                        <h4 class="roles-title">Key Responsibilities</h4>
                        <ul class="roles-list" id="roles-4">
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Overall management of all on-site activities</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Lead on Ground Team and tasking of works</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Programming of works to meet target and completion dates</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Works with Procurement officer on procuring materials</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Liaising with Subcontractors and the Structural Engineer & Project Team</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Reporting on-site works on a weekly basis</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Reports to the GM, Director /Project Architect & Manager</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Oversee quality control to ensure that the project progresses according to plans and specifications</span>
                            </li>
                        </ul>
                        <button class="toggle-roles-btn" data-target="roles-4">
                            <span>See More</span>
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Team Member 2 -->
            <div class="col-md-4">
                <div class="team-card">
                    <div class="card-header-custom">
                        <img src="<?php echo base_url(); ?>assets/img/default_profile_male.jpg" alt="" class="profile-img">
                        <h3 class="member-name">Mateo Koroi</h3>
                        <p class="member-designation">Graduate Architect | Project Manager</p>
                        <span class="member-experience">15 Years Experience</span>
                    </div>
                    <div class="card-body-custom">
                        <h4 class="roles-title">Key Responsibilities</h4>
                        <ul class="roles-list" id="roles-5">
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Supervise day-to-day operations on the Construction site & coordinate the activities of the construction crew, subcontractors, and trades people on site</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Ensure work is carried out according to the Drawing plan specifications and quality standards</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Work planning – plan and organize work schedule to ensure tasks are completed efficiently and on time</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Allocate resources such as labor, equipment, and materials to different areas on-site as needed</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Safety Management – enforce safety protocol under OHS</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Reports to the construction manager</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Quality Control – Monitor the quality of work being performed and ensure it meets the required standard</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Communication & problem solving</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Provide Progress reporting to the Construction Manager</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Highlighting Accomplishment, challenges, and any deviation from the project schedule and budget</span>
                            </li>
                        </ul>
                        <button class="toggle-roles-btn" data-target="roles-5">
                            <span>See More</span>
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Team Member 3 -->
            <div class="col-md-4">
                <div class="team-card">
                    <div class="card-header-custom">
                        <img src="<?php echo base_url(); ?>assets/img/default_profile_male.jpg" alt="Emma Rodriguez" class="profile-img">
                        <h3 class="member-name">Lepani Tamani</h3>
                        <p class="member-designation">Quantity Surveyor</p>
                        <span class="member-experience">15 Years Experience</span>
                    </div>
                    <div class="card-body-custom">
                        <h4 class="roles-title">Key Responsibilities</h4>
                        <ul class="roles-list" id="roles-6">
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Managing and controlling costs for the Project</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Cost Estimation – BILL OF QUANTITY</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Cost Planning – work closely with the project team to establish financial targets and monitor cost throughout the project life cycle</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Pricing and Procurement – work closely with Procurement officer and ensure that are conducted in a fair and transparent manner</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Contract Administration – prepare and review contract document including terms and conditions, payment schedules and variations</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Preparing progress claims, change orders and any dispute resolutions</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Reports to the Project & Construction Manager</span>
                            </li>
                        </ul>
                        <button class="toggle-roles-btn" data-target="roles-6">
                            <span>See More</span>
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-5 justify-content-center">
            <!-- Team Member 1 -->
            <div class="col-md-4">
                <div class="team-card">
                    <div class="card-header-custom">
                        <img src="<?php echo base_url(); ?>assets/img/default_profile_male.jpg" alt="" class="profile-img">
                        <h3 class="member-name">Ulaiasi Baivatu Jnr</h3>
                        <p class="member-designation">Procurement Officer</p>
                        <span class="member-experience">8 Years Experience</span>
                    </div>
                    <div class="card-body-custom">
                        <h4 class="roles-title">Key Responsibilities</h4>
                        <ul class="roles-list" id="roles-7">
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Managing day to day of purchasing</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Liaising with Construction Manager and QS on materials and equipment</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Liaising with suppliers and all deliveries</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Safety and health issues</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Team Member 2 -->
            <div class="col-md-4">
                <div class="team-card">
                    <div class="card-header-custom">
                        <img src="<?php echo base_url(); ?>assets/img/default_profile_male.jpg" alt="" class="profile-img">
                        <h3 class="member-name">William Cheer</h3>
                        <p class="member-designation">Workshop Supervisor</p>
                        <span class="member-experience">38 Years Experience</span>
                    </div>
                    <div class="card-body-custom">
                        <h4 class="roles-title">Key Responsibilities</h4>
                        <ul class="roles-list" id="roles-8">
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Managing day-to-day work with the workshop or offsite joinery works</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Project Tracking and delivery – Programming of All joinery or off-site carpentry works</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Liaising with on-site team such as the construction manager</span>
                            </li>
                            <li class="role-item">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Management and quality assurance in the workshop</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Reports to the construction manager</span>
                            </li>
                            <li class="role-item hidden">
                                <i class="fas fa-arrow-right role-icon"></i>
                                <span class="role-text">Overall operation at the workshop</span>
                            </li>
                        </ul>
                        <button class="toggle-roles-btn" data-target="roles-8">
                            <span>See More</span>
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            
        </div>
        
        
    </div>
</section>

<!-- MILESTONE -->
    <section id="milestone">
        <div class="container">
            <div class="row text-center justify-content-center gy-4">
                <h4 style="color:#fff;font-weight:300;">Teamwork multiplies individual capabilities into organizational strength, creating a collaborative force that drives innovation, enhances problem-solving, and builds a culture of shared success. When team members unite around common goals with complementary skills and mutual respect, they generate solutions and achieve results that far surpass what any individual could accomplish alone, ultimately determining an organization's capacity for growth, adaptation, and long-term excellence in an increasingly complex business landscape.</h4>
            </div>
        </div>
    </section>
    
<section id="about">
        <div class="container">
            <div class="row justify-content-center">
                <div class="row">
                    <div class="col-12">
                        <div class="intro">
                            <h6>Our Approach</h6>
                            <h1>Qulaity Managment</h1>
                        </div>
                         <p class="mx-auto" style="text-align:center;">At Brighton Holdings (BHPL), quality and safety are the cornerstones of our operations and our primary competitive advantage. We are committed to delivering services that not only meet but exceed client specifications and the highest industry standards in Fiji. This commitment extends to our unwavering dedication to Occupational Health & Safety, where we foster a proactive culture to protect our employees, partners, and visitors. Through strong leadership, continuous consultation, and regular policy review, we ensure a safe, responsible, and exceptional standard of work in everything we do.</p>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-12">
                        <h4 class="text-center">Quality Management Policy</h4>
                    </div>
                </div>
                <div class="row align-items-stretch mt-5">
                    <!-- Left Column -->
                    <div class="col-lg-6 mb-4">
                        <div class="content-box">
                            
                        <h5>The policy Brighton Holdings is committed to:</h5>
                            <ul class="fancy-list">
                                <li>
                                    <p class="mb-0">Consistently deliver quality products related to the group’s activities</p>
                                </li>
                                <li>
                                    <p class="mb-0">Meet the requirements of Quality Management Systems</p>
                                </li>
                                <li>
                                    <p class="mb-0">Meet client expectations in terms of time, cost, and quality</p>
                                </li>
                                <li>
                                    <p class="mb-0">Develop positive perceptions and confidence in the marketplace</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div class="col-lg-6 mb-4">
                        <div class="content-box">
                            <h5>The Policy relies on these basic principles:</h5>
                            <ul class="fancy-list">
                                <li>
                                    <p class="mb-0">Active participation, cooperation and dedication of everyone in the group</p>
                                </li>
                                <li>
                                    <p class="mb-0">All staff will be provided with, and be made aware of their quality assurance activities and obligations</p>
                                </li>
                                <li>
                                    <p class="mb-0">Meet Fiji’s best practice levels</p>
                                </li>
                                <li>
                                    <p class="mb-0">Group operation decisions, plans, and actions, will be conducted in accordance with the policy</p>
                                </li>
                                <li>
                                    <p class="mb-0">Review the efficiency of construction, minimizing risks, time and cost overruns</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="row g-4">
                    <div class="col-lg-12 col-md-12">
                        <div class="service" style="border-left:solid 10px #16a085;">
                            <h5>Quality Assurance: Driving Client Satisfaction and Competitive Excellence</h5>
                            <p>It is our fundamental belief that the quality assurance system which complies will not only increase client satisfaction, it will also enhance the group’s long-term productivity and competitiveness through continuous improvement of management, design, contract delivery and maintenance process.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section id="services" class="text-center">
        <div class="container">
        </div>
    </section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all role lists
    document.querySelectorAll('.roles-list').forEach(function(roleList) {
        const items = roleList.querySelectorAll('.role-item');
        const toggleBtn = roleList.parentElement.querySelector('.toggle-roles-btn');
        
        // Only show toggle button if there are more than 4 responsibilities
        if (items.length <= 4 && toggleBtn) {
            toggleBtn.style.display = 'none';
        }
        
        // Hide all items beyond the first 4
        items.forEach(function(item, index) {
            if (index >= 4) {
                item.classList.add('hidden');
            }
        });
    });
    
    // Add click event listeners to all toggle buttons
    document.querySelectorAll('.toggle-roles-btn').forEach(function(button) {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const roleList = document.getElementById(targetId);
            const items = roleList.querySelectorAll('.role-item');
            const isExpanded = this.classList.contains('expanded');
            
            if (isExpanded) {
                // Collapse - show only first 4 items
                items.forEach(function(item, index) {
                    if (index >= 4) {
                        item.classList.add('hidden');
                    }
                });
                this.innerHTML = '<span>See More</span><i class="fas fa-chevron-right"></i>';
                this.classList.remove('expanded');
            } else {
                // Expand - show all items
                items.forEach(function(item) {
                    item.classList.remove('hidden');
                });
                this.innerHTML = '<span>See Less</span><i class="fas fa-chevron-right"></i>';
                this.classList.add('expanded');
            }
        });
    });
});
</script>
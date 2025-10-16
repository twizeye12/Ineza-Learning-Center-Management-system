<?php
// Start the session
session_start();

// Check if the user is logged in, if not then redirect to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.html");
    include 'partials/header.php';
    exit;
}

// Include the database configuration file
require_once 'config/db_config.php';

// Get user information
 $page_title = "Dashboard";
 $page_heading = "Welcome, " . $_SESSION['first_name'];
 $user_id = $_SESSION['id'];
 $first_name = $_SESSION['first_name'];
 $last_name = $_SESSION['last_name'];

// Get enrolled courses (mock data for now)
 $enrolled_courses = [
    [
        'id' => 1,
        'title' => 'Introduction to Web Development',
        'instructor' => 'Dr. John Mukasa',
        'progress' => 75,
        'thumbnail' => 'assets/images/course1.jpg'
    ],
    [
        'id' => 2,
        'title' => 'Advanced PHP Programming',
        'instructor' => 'Prof. Victor Ntigura',
        'progress' => 40,
        'thumbnail' => 'assets/images/course2.jpg'
    ],
    [
        'id' => 3,
        'title' => 'Database Design & Management',
        'instructor' => 'Dr. Robert Mukama',
        'progress' => 90,
        'thumbnail' => 'assets/images/course3.jpg'
    ]
];

// Get available courses (mock data for now)
 $available_courses = [
    [
        'id' => 4,
        'title' => 'JavaScript Frameworks',
        'instructor' => 'Prof. Emile Rwaka',
        'description' => 'Learn modern JavaScript frameworks like React and Vue',
        'thumbnail' => 'assets/images/course4.jpg'
    ],
    [
        'id' => 5,
        'title' => 'Mobile App Development',
        'instructor' => 'Dr. Michael Bigwi',
        'description' => 'Build native mobile applications for iOS and Android',
        'thumbnail' => 'assets/images/course5.jpg'
    ]
];
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Ineza Learning Center</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <img src="assets/images/logo.png" alt="EduLMS Logo">
                    <span>Isange LC</span>
                </div>
                <button class="sidebar-toggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <div class="sidebar-menu">
                <ul>
                    <li class="active">
                        <a href="dashboard.php">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-book"></i>
                            <span>My Courses</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-calendar"></i>
                            <span>Calendar</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-chart-bar"></i>
                            <span>Progress</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="sidebar-footer">
                <div class="user-profile">
                    <div class="user-avatar">
                        <img src="https://picsum.photos/seed/<?php echo $user_id; ?>/40/40.jpg" alt="User Avatar">
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?php echo $first_name . ' ' . $last_name; ?></div>
                        <div class="user-role">Student</div>
                    </div>
                </div>
                <a href="auth/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-left">
                    <h1>Welcome, <?php echo $first_name; ?>!</h1>
                    <p>Here's what's happening with your courses today.</p>
                </div>
                <div class="header-right">
                    <div class="search-bar">
                        <input type="text" placeholder="Search courses...">
                        <i class="fas fa-search"></i>
                    </div>
                    <div class="notifications">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </div>
                </div>
            </header>
            
            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Stats Cards -->
                <div class="stats-cards">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo count($enrolled_courses); ?></h3>
                            <p>Enrolled Courses</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="stat-info">
                            <h3>12</h3>
                            <p>Completed Tasks</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="stat-info">
                            <h3>2</h3>
                            <p>Certificates</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <h3>48h</h3>
                            <p>Learning Time</p>
                        </div>
                    </div>
                </div>
                
                <!-- My Courses -->
                <div class="dashboard-section">
                    <h2>My Courses</h2>
                    <div class="courses-grid">
                        <?php foreach ($enrolled_courses as $course): ?>
                        <div class="course-card">
                            <div class="course-thumbnail">
                                <img src="<?php echo $course['thumbnail']; ?>" alt="<?php echo $course['title']; ?>">
                            </div>
                            <div class="course-info">
                                <h3><?php echo $course['title']; ?></h3>
                                <p class="course-instructor"><?php echo $course['instructor']; ?></p>
                                <div class="course-progress">
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?php echo $course['progress']; ?>%;"></div>
                                    </div>
                                    <span><?php echo $course['progress']; ?>% Complete</span>
                                </div>
                                <a href="#" class="btn btn-primary">Continue Learning</a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Available Courses -->
                <div class="dashboard-section">
                    <h2>Available Courses</h2>
                    <div class="courses-grid">
                        <?php foreach ($available_courses as $course): ?>
                        <div class="course-card">
                            <div class="course-thumbnail">
                                <img src="<?php echo $course['thumbnail']; ?>" alt="<?php echo $course['title']; ?>">
                            </div>
                            <div class="course-info">
                                <h3><?php echo $course['title']; ?></h3>
                                <p class="course-instructor"><?php echo $course['instructor']; ?></p>
                                <p class="course-description"><?php echo $course['description']; ?></p>
                                <a href="#" class="btn btn-secondary">Enroll Now</a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/dashboard.js"></script>
</body>
</html>


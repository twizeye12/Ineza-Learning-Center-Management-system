<?php
// Start the session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: ../login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?> | EduLMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-left">
                    <button class="sidebar-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1><?php echo isset($page_heading) ? $page_heading : 'Dashboard'; ?></h1>
                </div>
                <div class="header-right">
                    <div class="search-bar">
                        <input type="text" placeholder="Search courses...">
                        <i class="fas fa-search"></i>
                    </div>
                    <div class="notifications dropdown">
                        <button class="dropdown-toggle" id="notificationDropdown">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge">3</span>
                        </button>
                        <div class="dropdown-menu">
                            <div class="dropdown-header">Notifications</div>
                            <a href="#" class="dropdown-item">
                                <div class="notification-content">
                                    <div class="notification-title">New assignment posted</div>
                                    <div class="notification-time">2 hours ago</div>
                                </div>
                            </a>
                            <a href="#" class="dropdown-item">
                                <div class="notification-content">
                                    <div class="notification-title">Course deadline approaching</div>
                                    <div class="notification-time">1 day ago</div>
                                </div>
                            </a>
                            <a href="#" class="dropdown-item">
                                <div class="notification-content">
                                    <div class="notification-title">New course available</div>
                                    <div class="notification-time">3 days ago</div>
                                </div>
                            </a>
                            <div class="dropdown-footer">
                                <a href="#">View all notifications</a>
                            </div>
                        </div>
                    </div>
                    <div class="user-profile dropdown">
                        <button class="dropdown-toggle" id="userDropdown">
                            <div class="user-avatar">
                                <img src="https://picsum.photos/seed/<?php echo $_SESSION['id']; ?>/40/40.jpg" alt="User Avatar">
                            </div>
                            <div class="user-info">
                                <div class="user-name"><?php echo $_SESSION['first_name'] . ' ' . $_SESSION['last_name']; ?></div>
                                <div class="user-role">Student</div>
                            </div>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a href="profile.php" class="dropdown-item">
                                <i class="fas fa-user"></i> My Profile
                            </a>
                            <a href="settings.php" class="dropdown-item">
                                <i class="fas fa-cog"></i> Settings
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="auth/logout.php" class="dropdown-item">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Dashboard Content -->
            <div class="dashboard-content">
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








<?php
require_once 'config/db.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $query = "SELECT * FROM users WHERE username = :username";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    if ($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            
            // Log activity
            $log = "INSERT INTO activity_logs (user_id, action, ip_address) VALUES (:user_id, :action, :ip)";
            $logStmt = $db->prepare($log);
            $logStmt->execute([
                ':user_id' => $user['id'],
                ':action' => 'User logged in',
                ':ip' => $_SERVER['REMOTE_ADDR']
            ]);
            
            redirect('index.php');
        } else {
            $error = 'Invalid password!';
        }
    } else {
        $error = 'User not found!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Innovations IT - Asset Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* IT Team Background Image */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            opacity: 0.08;
            z-index: -1;
            pointer-events: none;
        }

        /* Navigation Bar */
        .navbar-custom {
            background: rgba(15, 12, 41, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.3);
            padding: 15px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(0, 255, 255, 0.2);
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: bold;
            background: linear-gradient(135deg, #00d2ff, #3a7bd5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .navbar-brand i {
            background: linear-gradient(135deg, #00d2ff, #3a7bd5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-size: 2rem;
        }

        .nav-link {
            color: #c4c4e6;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s;
        }

        .nav-link:hover {
            color: #00d2ff;
            transform: translateY(-2px);
        }

        /* Main Container */
        .main-container {
            padding-top: 80px;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        /* Hero Section */
        .hero-section {
            padding: 60px 0;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #00d2ff, #3a7bd5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: #c4c4e6;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #00d2ff, #3a7bd5);
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            margin-right: 15px;
            color: white;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,210,255,0.4);
        }

        .btn-outline-custom {
            background: transparent;
            border: 2px solid #00d2ff;
            color: #00d2ff;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-outline-custom:hover {
            background: linear-gradient(135deg, #00d2ff, #3a7bd5);
            color: white;
            border-color: transparent;
            transform: translateY(-3px);
        }

        /* Login Card */
        .login-card {
            background: rgba(15, 12, 41, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
            border: 1px solid rgba(0, 210, 255, 0.3);
        }

        .login-header {
            background: linear-gradient(135deg, #00d2ff, #3a7bd5);
            color: white;
            padding: 25px;
            text-align: center;
        }

        .login-header i {
            font-size: 3rem;
            margin-bottom: 10px;
        }

        .login-header h4 {
            margin: 0;
            font-weight: 600;
        }

        .login-body {
            padding: 30px;
        }

        .form-label {
            color: #c4c4e6;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid rgba(0, 210, 255, 0.3);
            background: rgba(255,255,255,0.1);
            color: white;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #00d2ff;
            box-shadow: 0 0 0 3px rgba(0,210,255,0.2);
            background: rgba(255,255,255,0.15);
            color: white;
        }

        .form-control::placeholder {
            color: #8888aa;
        }

        .input-group-text {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(0, 210, 255, 0.3);
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: #00d2ff;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }

        .btn-login {
            background: linear-gradient(135deg, #00d2ff, #3a7bd5);
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
            color: white;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,210,255,0.4);
        }

        /* Features Section */
        .features-section {
            padding: 80px 0;
            background: rgba(15, 12, 41, 0.8);
            backdrop-filter: blur(5px);
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 50px;
            background: linear-gradient(135deg, #00d2ff, #3a7bd5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .feature-card {
            background: rgba(15, 12, 41, 0.6);
            backdrop-filter: blur(5px);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            height: 100%;
            border: 1px solid rgba(0, 210, 255, 0.2);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,210,255,0.2);
            border-color: rgba(0, 210, 255, 0.5);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: rgba(0, 210, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .feature-icon i {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #00d2ff, #3a7bd5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .feature-card h5 {
            font-weight: 700;
            margin-bottom: 15px;
            color: #00d2ff;
        }

        .feature-card p {
            color: #c4c4e6;
            line-height: 1.6;
        }

        /* Statistics Section */
        .container.py-5 .feature-card {
            background: rgba(15, 12, 41, 0.6);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(0, 210, 255, 0.2);
        }

        .container.py-5 .text-primary {
            background: linear-gradient(135deg, #00d2ff, #3a7bd5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
        }

        .container.py-5 .text-muted {
            color: #8888aa !important;
        }

        /* Footer */
        .footer {
            background: #0f0c29;
            color: #8888aa;
            padding: 40px 0;
            text-align: center;
            border-top: 1px solid rgba(0, 210, 255, 0.2);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Alert styling */
        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            border-color: #dc3545;
            color: #ff8a92;
        }

        .btn-close {
            filter: invert(1);
        }

        hr {
            color: rgba(0, 210, 255, 0.3);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-section {
                text-align: center;
                padding: 30px 0;
            }
            
            .login-card {
                margin-top: 30px;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .feature-card {
                margin-bottom: 20px;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }

            .navbar-brand i {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-cpu"></i> Innovations IT Management System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#statistics">Statistics</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#login">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="main-container" id="home">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left Side - Hero Content -->
                <div class="col-lg-7 hero-section animate">
                    <h1 class="hero-title">
                        IT Assets Management System
                    </h1>
                    <p class="hero-subtitle">
                        Efficiently manage your organization's IT infrastructure including laptops, 
                        network devices, accessories, and printers all in one place.
                    </p>
                    <div class="mt-4">
                        <a href="#login" class="btn btn-primary-custom">
                            Get Started <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="#features" class="btn btn-outline-custom">
                            Learn More <i class="bi bi-book"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Side - Login Card -->
                <div class="col-lg-5 animate" id="login">
                    <div class="login-card">
                        <div class="login-header">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <h4>Welcome Back!</h4>
                            <p class="mb-0 opacity-75">Login to access your dashboard</p>
                        </div>
                        <div class="login-body">
                            <?php if($error): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                                        <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-login w-100 text-white">
                                    <i class="bi bi-box-arrow-in-right"></i> Login
                                </button>
                            </form>
                            
                            <hr class="my-4">
                            
                            <div class="text-center">
                                <small class="text-muted">
                                    <i class="bi bi-shield-check"></i> Secure Login | Innovations IT
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="features-section" id="features">
        <div class="container">
            <h2 class="section-title">Key Features</h2>
            <div class="row">
                <div class="col-md-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-laptop"></i>
                        </div>
                        <h5>Laptop Management</h5>
                        <p>Track serial numbers, models, specifications, assignments, and status of all laptops.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-hdd-network"></i>
                        </div>
                        <h5>Network Devices</h5>
                        <p>Manage switches, routers, firewalls with IP addresses, ports, and locations.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-printer"></i>
                        </div>
                        <h5>Printer Management</h5>
                        <p>Monitor printers, toner status, IP addresses, and maintenance schedules.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-tv"></i>
                        </div>
                        <h5>AV Systems</h5>
                        <p>Track projectors, TVs, conference devices with location and status.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="container py-5" id="statistics">
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-laptop"></i>
                    </div>
                    <h3 class="text-primary">500+</h3>
                    <p class="text-muted">Laptops Managed</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-hdd-stack"></i>
                    </div>
                    <h3 class="text-primary">200+</h3>
                    <p class="text-muted">Network Devices</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-printer"></i>
                    </div>
                    <h3 class="text-primary">150+</h3>
                    <p class="text-muted">Printers</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h3 class="text-primary">1000+</h3>
                    <p class="text-muted">Happy Users</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p class="mb-2">&copy; 2024 Innovations IT Management System. All rights reserved.</p>
            <small>
                <i class="bi bi-shield-check"></i> Secure Asset Management | 
                <i class="bi bi-clock-history"></i> Real-time Tracking |
                <i class="bi bi-graph-up"></i> Analytics Dashboard
            </small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.feature-card, .stat-box').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s ease-out';
            observer.observe(el);
        });
    </script>
</body>
</html>
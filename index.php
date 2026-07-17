<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'super_admin') header("Location: views/super_admin/dashboard.php");
    elseif ($_SESSION['role'] === 'admin') header("Location: views/admin/dashboard.php");
    elseif ($_SESSION['role'] === 'worker') header("Location: views/worker/dashboard.php");
    elseif ($_SESSION['role'] === 'resident') header("Location: views/resident/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMMS - Building Maintenance Management System</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .navbar-brand {
            font-weight: 800;
            color: #4e73df;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }

        /* Hero Section */
        .hero {
            position: relative;
            padding: 160px 0 100px;
            background: linear-gradient(135deg, #f1f5ff 0%, #ffffff 100%);
            text-align: center;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -10%; left: -10%;
            width: 50%; height: 50%;
            background: radial-gradient(circle, rgba(78, 115, 223, 0.1) 0%, rgba(255,255,255,0) 70%);
            z-index: 0;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -10%; right: -10%;
            width: 50%; height: 50%;
            background: radial-gradient(circle, rgba(28, 200, 138, 0.1) 0%, rgba(255,255,255,0) 70%);
            z-index: 0;
        }
        .hero-content {
            position: relative;
            z-index: 1;
        }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 20px;
            line-height: 1.2;
            letter-spacing: -1px;
        }
        .hero h1 span {
            background: linear-gradient(120deg, #4e73df, #1cc88a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero p {
            font-size: 1.2rem;
            color: #6c757d;
            max-width: 650px;
            margin: 0 auto 40px;
            font-weight: 400;
        }
        .btn-custom {
            padding: 14px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .btn-primary-custom {
            background: #4e73df;
            color: #fff;
            border: none;
            box-shadow: 0 10px 20px rgba(78, 115, 223, 0.3);
        }
        .btn-primary-custom:hover {
            background: #2e59d9;
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(78, 115, 223, 0.4);
            color: #fff;
        }

        /* Features Section */
        .features {
            padding: 80px 0;
            background: #fff;
        }
        .feature-card {
            padding: 40px 30px;
            border-radius: 20px;
            background: #ffffff;
            border: 1px solid #f0f0f0;
            transition: all 0.4s ease;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border-color: transparent;
        }
        .icon-box {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 25px;
        }
        .icon-blue { background: rgba(78, 115, 223, 0.1); color: #4e73df; }
        .icon-green { background: rgba(28, 200, 138, 0.1); color: #1cc88a; }
        .icon-orange { background: rgba(246, 194, 62, 0.1); color: #f6c23e; }
        
        .feature-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        .feature-text {
            color: #6c757d;
            line-height: 1.7;
        }

        /* Footer */
        .footer {
            background: #f8f9fa;
            padding: 40px 0;
            text-align: center;
            color: #a0a5ab;
            border-top: 1px solid #eee;
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .hero { padding: 120px 0 60px; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top py-3">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-buildings-fill me-2"></i>BMMS</a>
            <div class="ms-auto">
                <a href="login.php" class="btn btn-outline-primary fw-bold rounded-pill px-4">Login / Sign Up</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <h1>Smart <span>Building Maintenance</span> Made Simple</h1>
            <p>Experience seamless management of maintenance requests, worker assignments, and real-time tracking for your residential community.</p>
            <a href="login.php" class="btn btn-custom btn-primary-custom">Get Started Now</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="text-center mb-5 pb-3">
                <h2 class="fw-bold text-dark" style="font-size: 2.2rem; letter-spacing: -0.5px;">Why Choose BMMS?</h2>
                <p class="text-muted">Everything you need to keep your building running smoothly.</p>
            </div>
            
            <div class="row g-4">
                <!-- Feature 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box icon-blue">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <h3 class="feature-title">Instant Requests</h3>
                        <p class="feature-text">Residents can easily log electrical, plumbing, or cleaning issues from their dashboard in seconds.</p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box icon-orange">
                            <i class="bi bi-person-gear"></i>
                        </div>
                        <h3 class="feature-title">Smart Assignments</h3>
                        <p class="feature-text">Admins can swiftly assign tasks to the right workers. Workers get instant notifications via their personalized portal.</p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box icon-green">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h3 class="feature-title">Real-time Tracking</h3>
                        <p class="feature-text">Track the status of every request—from pending to completed—with live updates and expense tracking.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p class="mb-0 fw-semibold">&copy; <?= date('Y') ?> BMMS - Building Maintenance Management System. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

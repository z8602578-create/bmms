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
    <title>BMMS - Sign In</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            margin: 0; 
            padding: 0; 
            background: #ffffff;
            height: 100vh;
            overflow: hidden;
        }

        .login-container {
            display: flex;
            height: 100vh;
        }

        /* Left Side Image */
        .login-image {
            flex: 1;
            background: url('assets/img/login_bg.jpg') center center no-repeat;
            background-size: cover;
            position: relative;
        }

        .login-image-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, rgba(78, 115, 223, 0.8), rgba(28, 200, 138, 0.4));
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: #fff;
            text-align: center;
            padding: 40px;
        }

        .login-image-overlay h2 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .login-image-overlay p {
            font-size: 1.2rem;
            font-weight: 300;
            max-width: 400px;
            opacity: 0.9;
        }

        /* Right Side Form */
        .login-form-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #ffffff;
            position: relative;
        }

        .login-form-content {
            width: 100%;
            max-width: 420px;
        }

        .brand-logo {
            color: #4e73df;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-label {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #858796;
            margin-bottom: 8px;
        }

        .form-control {
            padding: 14px 20px;
            border-radius: 10px;
            border: 1px solid #e3e6f0;
            font-size: 1rem;
            background: #f8f9fc;
            transition: all 0.3s;
        }

        .form-control:focus {
            background: #ffffff;
            border-color: #4e73df;
            box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.1);
        }

        .btn-primary { 
            background: #4e73df; 
            border: none; 
            padding: 14px;
            font-size: 1.05rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s; 
        }

        .btn-primary:hover { 
            background: #2e59d9; 
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(78, 115, 223, 0.2);
        }

        .alert {
            border-radius: 10px;
            border: none;
            font-size: 0.9rem;
        }

        .back-link {
            position: absolute;
            top: 30px;
            right: 40px;
            color: #858796;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .back-link:hover { color: #4e73df; }

        @media (max-width: 991px) {
            .login-image { display: none; }
            .login-form-wrapper { background: #f4f7f6; }
            .login-form-content { background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Left Side Image -->
        <div class="login-image">
            <div class="login-image-overlay">
                <h2>Welcome Back</h2>
                <p>Sign in to manage your building maintenance, track progress, and stay connected.</p>
            </div>
        </div>

        <!-- Right Side Form -->
        <div class="login-form-wrapper">
            <a href="index.php" class="back-link"><i class="bi bi-arrow-left me-1"></i> Back to Home</a>
            
            <div class="login-form-content">
                <div class="brand-logo mb-4">
                    <i class="bi bi-buildings-fill"></i> BMMS
                </div>
                
                <h4 class="fw-bold mb-1" style="color: #3a3b45;">Sign In</h4>
                <p class="text-muted mb-4">Enter your credentials to access your account.</p>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger py-3"><i class="bi bi-exclamation-circle-fill me-2"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success py-3"><i class="bi bi-check-circle-fill me-2"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>

                <div id="alert-box" class="alert alert-danger py-3" style="display:none;"><i class="bi bi-exclamation-circle-fill me-2"></i> <span id="alert-text"></span></div>

                <form id="login-form" action="controllers/auth_controller.php" method="POST" autocomplete="off">
                    <input type="hidden" name="action" value="login">
                    
                    <div class="mb-4">
                        <label class="form-label">Email or ID (Worker / Resident)</label>
                        <input type="text" id="login-input" name="email" class="form-control" placeholder="e.g. W-ali123 or G3F-21B" autocomplete="off" required>
                    </div>
                    
                    <div class="mb-5">
                        <label class="form-label">Password</label>
                        <input type="password" id="password-input" name="password" class="form-control" placeholder="••••••••" autocomplete="new-password" required>
                    </div>
                    
                    <button type="submit" id="submit-btn" class="btn btn-primary w-100 shadow-sm">Sign In</button>
                </form>
                
                <div class="mt-5 text-center">
                    <p class="mb-1 text-muted small">Are you a resident without an account?</p>
                    <a href="views/auth/register.php" class="text-decoration-none fw-bold" style="color: #4e73df;">Create an Account</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Firebase Integration -->
    <script type="module">
        import { auth, signInWithEmailAndPassword, signOut } from "./config/firebase.js";

        const form = document.getElementById('login-form');
        const submitBtn = document.getElementById('submit-btn');
        const alertBox = document.getElementById('alert-box');
        const alertText = document.getElementById('alert-text');

        form.addEventListener('submit', async (e) => {
            const loginVal = document.getElementById('login-input').value.trim();
            const passwordVal = document.getElementById('password-input').value;

            // 1. Bypass Firebase for non-emails or default admins
            const isEmail = loginVal.includes('@');
            const isDefaultAdmin = (loginVal === 'admin@gmail.com' || loginVal === 'superadmin@gmail.com');

            if (!isEmail || isDefaultAdmin) {
                return; // Normal PHP login
            }

            e.preventDefault();
            alertBox.style.display = 'none';
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Authenticating...';

            try {
                // 2. Perform Firebase Auth
                const userCredential = await signInWithEmailAndPassword(auth, loginVal, passwordVal);
                const user = userCredential.user;

                // 3. Verify if email has been verified via the Gmail link
                if (!user.emailVerified) {
                    await signOut(auth);
                    submitBtn.disabled = false;
                    submitBtn.textContent = "Sign In";
                    alertText.textContent = "Your email is not verified. Please click the link sent to your Gmail.";
                    alertBox.style.display = 'block';
                    return;
                }

                // 4. Verification successful, proceed to establish local PHP session
                form.submit();
            } catch (error) {
                submitBtn.disabled = false;
                submitBtn.textContent = "Sign In";
                
                let errorMsg = error.message;
                if (error.code === 'auth/invalid-credential' || error.code === 'auth/user-not-found' || error.code === 'auth/wrong-password') {
                    errorMsg = "Invalid Email/ID or password.";
                }
                
                alertText.textContent = errorMsg;
                alertBox.style.display = 'block';
            }
        });
    </script>
</body>
</html>

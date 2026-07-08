<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AK Gym Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">💪 AK Gym</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="views/login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" style="background: linear-gradient(135deg, #FF6B35 0%, #004E89 100%); color: white; padding: 100px 20px; text-align: center;">
        <h1 style="font-size: 3rem; margin-bottom: 20px;">Welcome to AK Gym Management System</h1>
        <p style="font-size: 1.3rem; margin-bottom: 30px;">Manage your fitness center with ease and efficiency</p>
        <a href="views/login.php" class="btn btn-light btn-lg">Get Started</a>
    </section>

    <!-- Features Section -->
    <div class="container-main py-5">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="stat-card text-center">
                    <h3 style="color: #FF6B35; font-size: 2.5rem;">📊</h3>
                    <h5>Analytics Dashboard</h5>
                    <p>Real-time statistics and insights about your gym operations</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card text-center">
                    <h3 style="color: #FF6B35; font-size: 2.5rem;">👥</h3>
                    <h5>Member Management</h5>
                    <p>Register, track, and manage member profiles and memberships</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card text-center">
                    <h3 style="color: #FF6B35; font-size: 2.5rem;">🏃</h3>
                    <h5>QR Code Attendance</h5>
                    <p>Quick and accurate attendance tracking using QR codes</p>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-md-4 mb-4">
                <div class="stat-card text-center">
                    <h3 style="color: #FF6B35; font-size: 2.5rem;">💳</h3>
                    <h5>Payment Processing</h5>
                    <p>Secure payment management and receipt generation</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card text-center">
                    <h3 style="color: #FF6B35; font-size: 2.5rem;">👨‍🏫</h3>
                    <h5>Trainer Management</h5>
                    <p>Assign trainers and manage workout plans for members</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card text-center">
                    <h3 style="color: #FF6B35; font-size: 2.5rem;">⚙️</h3>
                    <h5>Equipment Tracking</h5>
                    <p>Monitor equipment status and maintenance schedules</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 AK Gym Management System. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>

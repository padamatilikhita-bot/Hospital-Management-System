<?php
// departments.php - Display all departments

require_once 'config.php';

// Get all departments from database
$query = "SELECT * FROM departments ORDER BY department_name";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departments - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f4f7fc;
            font-family: 'Inter', sans-serif;
        }
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
        }
        .page-header {
            background: linear-gradient(135deg, #0066b4 0%, #004b8f 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }
        .department-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            border: 1px solid #e0e0e0;
        }
        .department-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,102,180,0.2);
        }
        .department-icon {
            width: 80px;
            height: 80px;
            background: #e3f0ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .department-icon i {
            font-size: 40px;
            color: #0066b4;
        }
        .department-name {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #333;
        }
        .department-head {
            color: #0066b4;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .department-description {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .btn-view {
            background: #0066b4;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        .btn-view:hover {
            background: #004b8f;
            color: white;
        }
        .stats-badge {
            background: #f0f7ff;
            padding: 8px 15px;
            border-radius: 50px;
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 10px;
            color: #0066b4;
        }
        .footer {
            background: white;
            padding: 40px 0 20px;
            margin-top: 60px;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hospital-user me-2" style="color: #0066b4;"></i>
                <strong>MediCore HMS</strong>
            </a>
            <div class="d-flex">
                <a href="index.php" class="btn btn-outline-primary me-2">Home</a>
                <a href="departments.php" class="btn btn-primary me-2">Departments</a>
                <a href="services.php" class="btn btn-outline-primary me-2">Services</a>
                <?php if(isLoggedIn()): ?>
                    <a href="dashboard.php" class="btn btn-outline-primary me-2">Dashboard</a>
                    <a href="logout.php" class="btn btn-outline-danger">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-primary me-2">Login</a>
                    <a href="register.php" class="btn btn-primary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container text-center">
            <h1 class="display-4">Our Departments</h1>
            <p class="lead">Comprehensive medical care across specialized departments</p>
        </div>
    </div>

    <!-- Departments Grid -->
    <div class="container">
        <div class="row g-4">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($dept = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="department-card">
                            <div class="department-icon">
                                <i class="<?php echo $dept['icon']; ?>"></i>
                            </div>
                            <h3 class="department-name"><?php echo $dept['department_name']; ?></h3>
                            <div class="department-head">
                                <i class="fas fa-user-md me-2"></i><?php echo $dept['head_of_department']; ?>
                            </div>
                            <p class="department-description"><?php echo substr($dept['description'], 0, 150) . '...'; ?></p>
                            <div class="mb-3">
                                <span class="stats-badge">
                                    <i class="fas fa-user-md me-1"></i> 15+ Doctors
                                </span>
                                <span class="stats-badge">
                                    <i class="fas fa-procedures me-1"></i> 30+ Beds
                                </span>
                            </div>
                            <a href="showdepartments.php?id=<?php echo $dept['id']; ?>" class="btn-view">
                                View Department <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">No departments found.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-hospital-user me-2" style="color: #0066b4;"></i>MediCore HMS</h5>
                    <p>Providing quality healthcare management solutions since 2018.</p>
                </div>
                <div class="col-md-2">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-decoration-none">Home</a></li>
                        <li><a href="departments.php" class="text-decoration-none">Departments</a></li>
                        <li><a href="services.php" class="text-decoration-none">Services</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>Contact</h6>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-phone me-2"></i> +1 (888) 555-1234</li>
                        <li><i class="fas fa-envelope me-2"></i> info@medicore.com</li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>Follow Us</h6>
                    <div>
                        <a href="#" class="text-dark me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-dark me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-dark me-3"><i class="fab fa-linkedin fa-lg"></i></a>
                    </div>
                </div>
            </div>
            <hr class="mt-4">
            <div class="text-center">
                <p class="mb-0">&copy; 2024 MediCore HMS. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
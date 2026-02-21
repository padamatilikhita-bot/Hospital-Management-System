<?php
// showdepartments.php - Display single department details

require_once 'config.php';

// Get department ID from URL
$dept_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($dept_id == 0) {
    redirect('departments.php');
}

// Get department details
$dept_query = "SELECT * FROM departments WHERE id = $dept_id";
$dept_result = mysqli_query($conn, $dept_query);

if(mysqli_num_rows($dept_result) == 0) {
    redirect('departments.php');
}

$department = mysqli_fetch_assoc($dept_result);

// Get doctors in this department
$doctors_query = "SELECT d.*, u.first_name, u.last_name, u.email, u.phone 
                  FROM doctors d 
                  JOIN users u ON d.user_id = u.id 
                  WHERE d.department_id = $dept_id";
$doctors_result = mysqli_query($conn, $doctors_query);

// Get services in this department
$services_query = "SELECT * FROM services WHERE department_id = $dept_id AND is_active = 1";
$services_result = mysqli_query($conn, $services_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $department['department_name']; ?> - <?php echo SITE_NAME; ?></title>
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
        .department-header {
            background: linear-gradient(135deg, #0066b4 0%, #004b8f 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }
        .department-icon-large {
            font-size: 80px;
            margin-bottom: 20px;
        }
        .info-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .doctor-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,102,180,0.2);
        }
        .service-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #0066b4;
        }
        .btn-appointment {
            background: #0066b4;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }
        .btn-appointment:hover {
            background: #004b8f;
            color: white;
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

    <!-- Department Header -->
    <div class="department-header">
        <div class="container text-center">
            <div class="department-icon-large">
                <i class="<?php echo $department['icon']; ?>"></i>
            </div>
            <h1 class="display-4"><?php echo $department['department_name']; ?></h1>
            <p class="lead"><?php echo $department['description']; ?></p>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-md-8">
                <!-- Department Info -->
                <div class="info-card">
                    <h3 class="mb-4">About the Department</h3>
                    <p><?php echo $department['description']; ?></p>
                    
                    <h4 class="mt-4 mb-3">Department Head</h4>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-md fa-3x me-3" style="color: #0066b4;"></i>
                        <div>
                            <h5 class="mb-1"><?php echo $department['head_of_department']; ?></h5>
                            <p class="text-muted mb-0">Head of Department</p>
                        </div>
                    </div>
                </div>

                <!-- Services -->
                <div class="info-card">
                    <h3 class="mb-4">Our Services</h3>
                    <?php if(mysqli_num_rows($services_result) > 0): ?>
                        <?php while($service = mysqli_fetch_assoc($services_result)): ?>
                            <div class="service-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="mb-1"><?php echo $service['service_name']; ?></h5>
                                        <p class="text-muted mb-0"><?php echo $service['description']; ?></p>
                                        <small class="text-primary">
                                            <i class="fas fa-clock me-1"></i> <?php echo $service['duration']; ?>
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <h5 class="text-primary mb-2">$<?php echo number_format($service['price'], 2); ?></h5>
                                        <a href="book-appointment.php?service=<?php echo $service['id']; ?>" class="btn btn-sm btn-outline-primary">Book</a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted">No services listed for this department.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <!-- Quick Info -->
                <div class="info-card">
                    <h4 class="mb-3">Quick Info</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-user-md me-2" style="color: #0066b4;"></i>
                            <strong>Doctors:</strong> <?php echo mysqli_num_rows($doctors_result); ?>+
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-clock me-2" style="color: #0066b4;"></i>
                            <strong>Hours:</strong> Mon-Fri, 8AM - 8PM
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone me-2" style="color: #0066b4;"></i>
                            <strong>Emergency:</strong> +1 (888) 555-0000
                        </li>
                    </ul>
                    <a href="book-appointment.php?dept=<?php echo $department['id']; ?>" class="btn-appointment w-100 text-center">
                        Book Appointment <i class="fas fa-calendar-check ms-2"></i>
                    </a>
                </div>

                <!-- Doctors -->
                <div class="info-card">
                    <h4 class="mb-3">Our Doctors</h4>
                    <?php if(mysqli_num_rows($doctors_result) > 0): ?>
                        <?php while($doctor = mysqli_fetch_assoc($doctors_result)): ?>
                            <div class="doctor-card">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-circle fa-2x me-3" style="color: #0066b4;"></i>
                                    <div>
                                        <h6 class="mb-1">Dr. <?php echo $doctor['first_name'] . ' ' . $doctor['last_name']; ?></h6>
                                        <p class="text-muted mb-0 small"><?php echo $doctor['specialization'] ?? 'General Physician'; ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted">No doctors assigned yet.</p>
                    <?php endif; ?>
                </div>
            </div>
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
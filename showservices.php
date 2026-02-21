<?php
// showservices.php - Display single service details

require_once 'config.php';

// Get service ID from URL
$service_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($service_id == 0) {
    redirect('services.php');
}

// Get service details with department name
$query = "SELECT s.*, d.department_name, d.id as dept_id 
          FROM services s 
          LEFT JOIN departments d ON s.department_id = d.id 
          WHERE s.id = $service_id AND s.is_active = 1";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0) {
    redirect('services.php');
}

$service = mysqli_fetch_assoc($result);

// Get related services from same department
$related_query = "SELECT * FROM services 
                  WHERE department_id = '{$service['department_id']}' 
                  AND id != $service_id 
                  AND is_active = 1 
                  LIMIT 4";
$related_result = mysqli_query($conn, $related_query);

// Get available doctors for this service/department
$doctors_query = "SELECT d.*, u.first_name, u.last_name, u.email 
                  FROM doctors d 
                  JOIN users u ON d.user_id = u.id 
                  WHERE d.department_id = '{$service['department_id']}' 
                  LIMIT 3";
$doctors_result = mysqli_query($conn, $doctors_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $service['service_name']; ?> - <?php echo SITE_NAME; ?></title>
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
        .service-header {
            background: linear-gradient(135deg, #0066b4 0%, #004b8f 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }
        .service-icon-large {
            font-size: 80px;
            margin-bottom: 20px;
        }
        .service-detail-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .info-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            height: 100%;
        }
        .price-tag {
            font-size: 48px;
            font-weight: 700;
            color: #0066b4;
        }
        .duration-badge {
            background: #e3f0ff;
            color: #0066b4;
            padding: 8px 20px;
            border-radius: 50px;
            display: inline-block;
            font-weight: 600;
        }
        .feature-list {
            list-style: none;
            padding: 0;
        }
        .feature-list li {
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .feature-list li:last-child {
            border-bottom: none;
        }
        .feature-list i {
            color: #0066b4;
            width: 25px;
        }
        .btn-book {
            background: #0066b4;
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.2rem;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        .btn-book:hover {
            background: #004b8f;
            color: white;
        }
        .btn-outline-book {
            background: transparent;
            color: #0066b4;
            border: 2px solid #0066b4;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        .btn-outline-book:hover {
            background: #0066b4;
            color: white;
        }
        .doctor-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            transition: transform 0.3s;
        }
        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,102,180,0.1);
        }
        .related-service-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s;
            height: 100%;
            border: 1px solid #e0e0e0;
        }
        .related-service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,102,180,0.1);
        }
        .related-icon {
            font-size: 40px;
            color: #0066b4;
            margin-bottom: 15px;
        }
        .footer {
            background: white;
            padding: 40px 0 20px;
            margin-top: 60px;
            border-top: 1px solid #e0e0e0;
        }
        .breadcrumb {
            background: transparent;
            padding: 0;
        }
        .breadcrumb a {
            color: white;
            opacity: 0.8;
            text-decoration: none;
        }
        .breadcrumb a:hover {
            opacity: 1;
        }
        .breadcrumb .active {
            color: white;
            font-weight: 600;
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
                <a href="departments.php" class="btn btn-outline-primary me-2">Departments</a>
                <a href="services.php" class="btn btn-primary me-2">Services</a>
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

    <!-- Service Header -->
    <div class="service-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="services.php">Services</a></li>
                    <li class="breadcrumb-item"><a href="departments.php?id=<?php echo $service['department_id']; ?>"><?php echo $service['department_name']; ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $service['service_name']; ?></li>
                </ol>
            </nav>
            <div class="text-center">
                <div class="service-icon-large">
                    <i class="<?php echo $service['icon'] ?? 'fas fa-stethoscope'; ?>"></i>
                </div>
                <h1 class="display-4"><?php echo $service['service_name']; ?></h1>
                <p class="lead"><?php echo $service['department_name']; ?> Department</p>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Main Service Details -->
        <div class="row">
            <div class="col-md-8">
                <div class="service-detail-card">
                    <h2 class="mb-4">Service Overview</h2>
                    <p class="lead"><?php echo $service['description']; ?></p>
                    
                    <hr class="my-4">
                    
                    <h3 class="mb-3">What to Expect</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle me-2"></i> Professional medical staff</li>
                                <li><i class="fas fa-check-circle me-2"></i> Modern equipment</li>
                                <li><i class="fas fa-check-circle me-2"></i> Quick results</li>
                                <li><i class="fas fa-check-circle me-2"></i> Comfortable environment</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle me-2"></i> Insurance accepted</li>
                                <li><i class="fas fa-check-circle me-2"></i> Follow-up care</li>
                                <li><i class="fas fa-check-circle me-2"></i> Digital reports</li>
                                <li><i class="fas fa-check-circle me-2"></i> Emergency support</li>
                            </ul>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h3 class="mb-3">Preparation Instructions</h3>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Please arrive 15 minutes before your appointment. Bring your ID and insurance card.
                        <?php if($service['service_name'] == 'ECG/EKG'): ?>
                            Avoid applying lotions or oils on your chest before the test.
                        <?php elseif($service['service_name'] == 'Blood Test'): ?>
                            Fast for 8-12 hours before the test (water only).
                        <?php elseif($service['service_name'] == 'MRI Scan'): ?>
                            Remove all metal objects and inform us if you have any implants.
                        <?php else: ?>
                            No special preparation required unless specified by your doctor.
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Related Services -->
                <?php if(mysqli_num_rows($related_result) > 0): ?>
                <div class="mt-4">
                    <h3 class="mb-4">Related Services</h3>
                    <div class="row">
                        <?php while($related = mysqli_fetch_assoc($related_result)): ?>
                        <div class="col-md-6 mb-4">
                            <div class="related-service-card">
                                <div class="related-icon">
                                    <i class="<?php echo $related['icon'] ?? 'fas fa-stethoscope'; ?>"></i>
                                </div>
                                <h5><?php echo $related['service_name']; ?></h5>
                                <p class="text-muted small"><?php echo substr($related['description'], 0, 80); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-primary fw-bold">$<?php echo number_format($related['price'], 2); ?></span>
                                    <a href="showservices.php?id=<?php echo $related['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="col-md-4">
                <!-- Price Card -->
                <div class="info-card mb-4">
                    <div class="text-center mb-4">
                        <span class="duration-badge mb-3">
                            <i class="fas fa-clock me-2"></i><?php echo $service['duration']; ?>
                        </span>
                        <div class="price-tag">$<?php echo number_format($service['price'], 2); ?></div>
                        <p class="text-muted">Inclusive of all taxes</p>
                    </div>
                    
                    <a href="book-appointment.php?service=<?php echo $service['id']; ?>" class="btn-book w-100 text-center mb-3">
                        Book Appointment <i class="fas fa-calendar-check ms-2"></i>
                    </a>
                    
                    <a href="departments.php?id=<?php echo $service['department_id']; ?>" class="btn-outline-book w-100 text-center">
                        View Department <i class="fas fa-building ms-2"></i>
                    </a>
                    
                    <hr class="my-4">
                    
                    <h5><i class="fas fa-shield-alt me-2" style="color: #0066b4;"></i> Guaranteed</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Best price guarantee</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Free cancellation</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Secure payment</li>
                    </ul>
                </div>
                
                <!-- Available Doctors -->
                <div class="info-card">
                    <h4 class="mb-3">Available Specialists</h4>
                    <?php if(mysqli_num_rows($doctors_result) > 0): ?>
                        <?php while($doctor = mysqli_fetch_assoc($doctors_result)): ?>
                            <div class="doctor-card">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-circle fa-3x me-3" style="color: #0066b4;"></i>
                                    <div>
                                        <h6 class="mb-1">Dr. <?php echo $doctor['first_name'] . ' ' . $doctor['last_name']; ?></h6>
                                        <p class="text-muted mb-1 small"><?php echo $doctor['specialization'] ?? 'Specialist'; ?></p>
                                        <p class="mb-0 small">
                                            <i class="fas fa-clock me-1 text-primary"></i>
                                            <?php echo date('h:i A', strtotime($doctor['available_from'])); ?> - 
                                            <?php echo date('h:i A', strtotime($doctor['available_to'])); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                        <div class="text-center mt-3">
                            <a href="doctors.php?dept=<?php echo $service['department_id']; ?>" class="btn btn-link text-primary">
                                View all doctors <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No doctors available at the moment.</p>
                    <?php endif; ?>
                </div>
                
                <!-- Contact Info -->
                <div class="info-card mt-4">
                    <h5><i class="fas fa-phone-alt me-2" style="color: #0066b4;"></i> Need Help?</h5>
                    <p class="mb-2">Call us for assistance</p>
                    <h4 class="text-primary">+1 (888) 555-1234</h4>
                    <p class="text-muted small mb-0">Mon-Fri, 8am - 8pm</p>
                </div>
            </div>
        </div>
        
        <!-- Customer Reviews Section -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="service-detail-card">
                    <h3 class="mb-4">Patient Reviews</h3>
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <div class="display-1 text-primary">4.8</div>
                            <div class="text-warning mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <p class="text-muted">Based on 128 reviews</p>
                        </div>
                        <div class="col-md-8">
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="me-2" style="width: 60px;">5 stars</div>
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                                    </div>
                                    <span class="ms-2">85%</span>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <div class="me-2" style="width: 60px;">4 stars</div>
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-primary" style="width: 10%"></div>
                                    </div>
                                    <span class="ms-2">10%</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <div class="me-2" style="width: 60px;">3 stars</div>
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-primary" style="width: 5%"></div>
                                    </div>
                                    <span class="ms-2">5%</span>
                                </div>
                            </div>
                        </div>
                    </div>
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
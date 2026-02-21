<?php
// services.php - Display all services

require_once 'config.php';

// Get all services with department names
$query = "SELECT s.*, d.department_name 
          FROM services s 
          LEFT JOIN departments d ON s.department_id = d.id 
          WHERE s.is_active = 1 
          ORDER BY d.department_name, s.service_name";
$result = mysqli_query($conn, $query);

// Get departments for filtering
$dept_query = "SELECT * FROM departments ORDER BY department_name";
$dept_result = mysqli_query($conn, $dept_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - <?php echo SITE_NAME; ?></title>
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
        .service-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            height: 100%;
            border: 1px solid #e0e0e0;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,102,180,0.2);
        }
        .service-icon {
            width: 60px;
            height: 60px;
            background: #e3f0ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }
        .service-icon i {
            font-size: 30px;
            color: #0066b4;
        }
        .service-name {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #333;
        }
        .service-dept {
            color: #0066b4;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .service-description {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
            line-height: 1.6;
        }
        .service-price {
            font-size: 24px;
            font-weight: 700;
            color: #0066b4;
            margin-bottom: 10px;
        }
        .service-duration {
            color: #999;
            font-size: 14px;
            margin-bottom: 15px;
        }
        .btn-book {
            background: #0066b4;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
            width: 100%;
        }
        .btn-book:hover {
            background: #004b8f;
            color: white;
        }
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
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

    <!-- Page Header -->
    <div class="page-header">
        <div class="container text-center">
            <h1 class="display-4">Our Services</h1>
            <p class="lead">Comprehensive healthcare services at affordable prices</p>
        </div>
    </div>

    <div class="container">
        <!-- Filter Section -->
        <div class="filter-section">
            <div class="row">
                <div class="col-md-4">
                    <select class="form-select" id="departmentFilter">
                        <option value="">All Departments</option>
                        <?php while($dept = mysqli_fetch_assoc($dept_result)): ?>
                            <option value="<?php echo $dept['id']; ?>"><?php echo $dept['department_name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" id="searchService" placeholder="Search services...">
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="priceFilter">
                        <option value="">All Prices</option>
                        <option value="0-100">Under $100</option>
                        <option value="100-500">$100 - $500</option>
                        <option value="500-1000">$500 - $1000</option>
                        <option value="1000+">$1000+</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Services Grid -->
        <div class="row g-4" id="servicesGrid">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($service = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-6 col-lg-4 service-item" 
                         data-department="<?php echo $service['department_id']; ?>"
                         data-price="<?php echo $service['price']; ?>">
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="<?php echo $service['icon'] ?? 'fas fa-stethoscope'; ?>"></i>
                            </div>
                            <h3 class="service-name"><?php echo $service['service_name']; ?></h3>
                            <div class="service-dept">
                                <i class="fas fa-building me-1"></i> <?php echo $service['department_name']; ?>
                            </div>
                            <p class="service-description"><?php echo $service['description']; ?></p>
                            <div class="service-price">$<?php echo number_format($service['price'], 2); ?></div>
                            <div class="service-duration">
                                <i class="fas fa-clock me-1"></i> <?php echo $service['duration']; ?>
                            </div>
                            <a href="book-appointment.php?service=<?php echo $service['id']; ?>" class="btn-book">
                                Book Now <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">No services found.</div>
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
    <script>
        // Simple filter functionality
        document.getElementById('departmentFilter').addEventListener('change', filterServices);
        document.getElementById('searchService').addEventListener('keyup', filterServices);
        document.getElementById('priceFilter').addEventListener('change', filterServices);

        function filterServices() {
            const department = document.getElementById('departmentFilter').value;
            const search = document.getElementById('searchService').value.toLowerCase();
            const price = document.getElementById('priceFilter').value;
            
            const services = document.querySelectorAll('.service-item');
            
            services.forEach(service => {
                let show = true;
                
                // Department filter
                if (department && service.dataset.department !== department) {
                    show = false;
                }
                
                // Search filter
                if (search) {
                    const name = service.querySelector('.service-name').textContent.toLowerCase();
                    const desc = service.querySelector('.service-description').textContent.toLowerCase();
                    if (!name.includes(search) && !desc.includes(search)) {
                        show = false;
                    }
                }
                
                // Price filter
                if (price) {
                    const servicePrice = parseFloat(service.dataset.price);
                    if (price === '0-100' && servicePrice > 100) show = false;
                    if (price === '100-500' && (servicePrice < 100 || servicePrice > 500)) show = false;
                    if (price === '500-1000' && (servicePrice < 500 || servicePrice > 1000)) show = false;
                    if (price === '1000+' && servicePrice < 1000) show = false;
                }
                
                service.style.display = show ? 'block' : 'none';
            });
        }
    </script>
</body>
</html>
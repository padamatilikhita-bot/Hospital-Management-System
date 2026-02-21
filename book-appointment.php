<?php
// book-appointment.php
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header("Location: login.php?redirect=book-appointment.php");
    exit();
}

$service_id = isset($_GET['service']) ? (int)$_GET['service'] : 0;
$doctor_id = isset($_GET['doctor']) ? (int)$_GET['doctor'] : 0;
$department_id = isset($_GET['dept']) ? (int)$_GET['dept'] : 0;

// Get service details if service_id is provided
$service = null;
if ($service_id > 0) {
    $query = "SELECT s.*, d.department_name FROM services s 
              LEFT JOIN departments d ON s.department_id = d.id 
              WHERE s.id = $service_id";
    $result = mysqli_query($conn, $query);
    $service = mysqli_fetch_assoc($result);
}

// Get doctors list
$doctor_query = "SELECT d.*, u.first_name, u.last_name, dept.department_name 
                 FROM doctors d 
                 JOIN users u ON d.user_id = u.id 
                 LEFT JOIN departments dept ON d.department_id = dept.id";
if ($department_id > 0) {
    $doctor_query .= " WHERE d.department_id = $department_id";
} elseif ($service && $service['department_id']) {
    $doctor_query .= " WHERE d.department_id = " . $service['department_id'];
}
$doctor_result = mysqli_query($conn, $doctor_query);

// Handle form submission
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $selected_doctor = (int)$_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $symptoms = sanitize($_POST['symptoms']);
    
    // Get patient id for logged in user
    $user_id = $_SESSION['user_id'];
    $patient_query = "SELECT id FROM patients WHERE user_id = $user_id";
    $patient_result = mysqli_query($conn, $patient_query);
    
    if (mysqli_num_rows($patient_result) > 0) {
        $patient = mysqli_fetch_assoc($patient_result);
        $patient_id = $patient['id'];
        
        // Generate appointment number
        $appointment_no = 'APT-' . date('Ymd') . '-' . rand(1000, 9999);
        
        // Insert appointment
        $insert_query = "INSERT INTO appointments (appointment_no, patient_id, doctor_id, service_id, appointment_date, appointment_time, symptoms) 
                         VALUES ('$appointment_no', $patient_id, $selected_doctor, " . ($service_id ?: 'NULL') . ", '$appointment_date', '$appointment_time', '$symptoms')";
        
        if (mysqli_query($conn, $insert_query)) {
            $message = "Appointment booked successfully! Your appointment number is: $appointment_no";
        } else {
            $error = "Error booking appointment: " . mysqli_error($conn);
        }
    } else {
        $error = "Patient record not found. Please complete your profile.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - MediCore HMS</title>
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
        .booking-container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .service-info {
            background: #e3f0ff;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #e0e0e0;
            margin-bottom: 20px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0066b4;
            box-shadow: 0 0 0 0.2rem rgba(0,102,180,0.25);
        }
        .btn-book {
            background: #0066b4;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
        }
        .btn-book:hover {
            background: #004b8f;
        }
        .alert {
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hospital-user me-2" style="color: #0066b4;"></i>
                <strong>MediCore HMS</strong>
            </a>
            <div>
                <a href="index.php" class="btn btn-outline-primary me-2">Home</a>
                <a href="departments.php" class="btn btn-outline-primary me-2">Departments</a>
                <a href="services.php" class="btn btn-outline-primary me-2">Services</a>
                <a href="logout.php" class="btn btn-outline-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="booking-container">
            <h2 class="mb-4">Book Appointment</h2>
            
            <?php if($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($service): ?>
                <div class="service-info">
                    <h4><?php echo $service['service_name']; ?></h4>
                    <p><?php echo $service['description']; ?></p>
                    <p><strong>Department:</strong> <?php echo $service['department_name']; ?></p>
                    <p><strong>Duration:</strong> <?php echo $service['duration']; ?></p>
                    <p><strong>Price:</strong> $<?php echo number_format($service['price'], 2); ?></p>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Select Doctor</label>
                    <select name="doctor_id" class="form-select" required>
                        <option value="">Choose a doctor</option>
                        <?php while($doctor = mysqli_fetch_assoc($doctor_result)): ?>
                            <option value="<?php echo $doctor['id']; ?>" <?php echo ($doctor_id == $doctor['id']) ? 'selected' : ''; ?>>
                                Dr. <?php echo $doctor['first_name'] . ' ' . $doctor['last_name']; ?> 
                                (<?php echo $doctor['department_name'] ?? 'General'; ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Appointment Date</label>
                            <input type="date" name="appointment_date" class="form-control" required 
                                   min="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d', strtotime('+30 days')); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Appointment Time</label>
                            <input type="time" name="appointment_time" class="form-control" required 
                                   min="09:00" max="18:00">
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Symptoms / Reason for visit</label>
                    <textarea name="symptoms" class="form-control" rows="4" placeholder="Please describe your symptoms or reason for appointment" required></textarea>
                </div>
                
                <button type="submit" class="btn-book">
                    <i class="fas fa-calendar-check me-2"></i>Confirm Booking
                </button>
            </form>
        </div>
    </div>
</body>
</html>
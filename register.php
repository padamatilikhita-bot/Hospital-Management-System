<?php
// register.php - User registration page

require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = sanitize($_POST['phone']);
    $hospital = sanitize($_POST['hospital']);
    $user_type = sanitize($_POST['user_type']);
    
    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $check_query = "SELECT id FROM users WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = "Email already registered. Please use a different email.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            $insert_query = "INSERT INTO users (first_name, last_name, email, password, phone, hospital, user_type) 
                            VALUES ('$first_name', '$last_name', '$email', '$hashed_password', '$phone', '$hospital', '$user_type')";
            
            if (mysqli_query($conn, $insert_query)) {
                $user_id = mysqli_insert_id($conn);
                
                // If user is patient, create patient record
                if ($user_type == 'patient') {
                    $patient_id = generateUniqueId('PAT');
                    $patient_query = "INSERT INTO patients (user_id, patient_id) VALUES ($user_id, '$patient_id')";
                    mysqli_query($conn, $patient_query);
                }
                
                // If user is doctor, create doctor record
                if ($user_type == 'doctor') {
                    $doctor_id = generateUniqueId('DOC');
                    $doctor_query = "INSERT INTO doctors (user_id, doctor_id) VALUES ($user_id, '$doctor_id')";
                    mysqli_query($conn, $doctor_query);
                }
                
                // Set success message and redirect to login page after 2 seconds
                $success = "Registration successful! Redirecting to login page...";
                header("refresh:2; url=login.php");
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0066b4 0%, #004b8f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .register-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .register-header i {
            font-size: 48px;
            color: #0066b4;
            margin-bottom: 15px;
        }
        .register-header h2 {
            color: #333;
            font-weight: 700;
        }
        .register-header p {
            color: #666;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #e0e0e0;
            margin-bottom: 15px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0066b4;
            box-shadow: 0 0 0 0.2rem rgba(0,102,180,0.25);
        }
        .btn-register {
            background: #0066b4;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-register:hover {
            background: #004b8f;
            color: white;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        .login-link a {
            color: #0066b4;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <i class="fas fa-hospital-user"></i>
            <h2>Create Account</h2>
            <p>Join MediCore Hospital Management System</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" onsubmit="return validateForm()">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" class="form-control" name="first_name" placeholder="First Name *" required value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control" name="last_name" placeholder="Last Name *" required value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
                </div>
            </div>
            
            <input type="email" class="form-control" name="email" placeholder="Email Address *" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            
            <div class="row">
                <div class="col-md-6">
                    <input type="password" class="form-control" name="password" placeholder="Password *" required id="password">
                </div>
                <div class="col-md-6">
                    <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password *" required id="confirm_password">
                </div>
            </div>
            
            <input type="tel" class="form-control" name="phone" placeholder="Phone Number" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
            
            <input type="text" class="form-control" name="hospital" placeholder="Hospital/Organization" value="<?php echo isset($_POST['hospital']) ? htmlspecialchars($_POST['hospital']) : ''; ?>">
            
            <select class="form-select" name="user_type" required>
                <option value="" disabled selected>Select User Type *</option>
                <option value="patient" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] == 'patient') ? 'selected' : ''; ?>>Patient</option>
                <option value="doctor" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] == 'doctor') ? 'selected' : ''; ?>>Doctor</option>
                <option value="staff" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] == 'staff') ? 'selected' : ''; ?>>Hospital Staff</option>
            </select>
            
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" id="terms" required>
                <label class="form-check-label" for="terms">I agree to the <a href="#">Terms of Service</a></label>
            </div>
            
            <button type="submit" class="btn btn-register">Register <i class="fas fa-arrow-right ms-2"></i></button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
    
    <script>
        function validateForm() {
            var password = document.getElementById("password").value;
            var confirm = document.getElementById("confirm_password").value;
            
            if (password != confirm) {
                alert("Passwords do not match!");
                return false;
            }
            
            if (password.length < 8) {
                alert("Password must be at least 8 characters long!");
                return false;
            }
            
            return true;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
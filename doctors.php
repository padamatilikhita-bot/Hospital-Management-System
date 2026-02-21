<?php
// doctors.php
require_once 'config.php';

$query = "SELECT d.*, u.first_name, u.last_name, u.email, u.phone, dept.department_name 
          FROM doctors d 
          JOIN users u ON d.user_id = u.id 
          LEFT JOIN departments dept ON d.department_id = dept.id";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Our Doctors - MediCore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Our Doctors</h2>
        <div class="row">
            <?php while($doctor = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Dr. <?php echo $doctor['first_name'] . ' ' . $doctor['last_name']; ?></h5>
                        <p><?php echo $doctor['specialization']; ?></p>
                        <p>Department: <?php echo $doctor['department_name']; ?></p>
                        <a href="book-appointment.php?doctor=<?php echo $doctor['id']; ?>" class="btn btn-primary">Book</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>

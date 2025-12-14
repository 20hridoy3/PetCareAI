<?php
include 'db_connect.php';
session_start();

// Get logged-in user info
$user_id = $_SESSION['user_id']; 

// ---------- SAVE FORM DATA ----------
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $full_name = $_POST['full_name'];
  $pet_type = $_POST['pet_type'];
  $doctor_id = $_POST['doctor_id'];
  $problem = $_POST['problem'];

  // Insert using user_id + session email
  $sql_insert = "INSERT INTO contact_vet (user_id, full_name, email, pet_type, doctor_id, problem)
                 VALUES ('$user_id', '$full_name', '$email', '$pet_type', '$doctor_id', '$problem')";

  if ($conn->query($sql_insert) === TRUE) {
    echo "<script>
            alert('Your request has been submitted successfully!');
            window.location.href='contact-vet.php';
          </script>";
  } else {
    echo "<script>alert('Error saving data!');</script>";
  }
}

// ---------- FETCH DOCTORS ----------
$sql = "SELECT id, name FROM doctors";
$result = $conn->query($sql);

// ---------- FETCH USER'S REQUESTS ----------
$requests = [];
$sql_req = "SELECT cv.*, d.name AS doctor_name 
            FROM contact_vet cv 
            LEFT JOIN doctors d ON cv.doctor_id = d.id 
            WHERE cv.user_id = '$user_id'
            ORDER BY cv.created_at DESC";

$res_req = $conn->query($sql_req);
if ($res_req->num_rows > 0) {
    while ($row = $res_req->fetch_assoc()) {
        $requests[] = $row;
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Contact Vet | PetCareAI</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{font-family:'Poppins',sans-serif;}
.hero{background:url('images/vet consult.jpg') center/cover no-repeat;height:40vh;display:flex;align-items:center;justify-content:center;text-align:center;color:white;}
.hero h1{font-weight:700;}
.table-wrapper{margin-top:40px;}
</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="images/PetCare Logo.jpg" width="40" height="40" class="me-2" />
      PetCareAI
    </a>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="user-dashboard.php">Home</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero">
<div class="container">
  <h1>Talk to Certified Vets Online Anytime</h1>
  <p class="lead">Expert advice, 24/7 — because your pet’s health can’t wait.</p>
  <a href="#book" class="btn btn-warning btn-lg mt-3"><i class="bi bi-chat-dots me-1"></i> Start</a>
</div>
</section>

<!-- Booking Form -->
<section id="book" class="py-5">
<div class="container">
<h2 class="text-center mb-4">Talk to Certified Vets</h2>

<form method="POST" class="row g-3">

  <div class="col-md-6">
    <label class="form-label">Full Name</label>
    <input type="text" name="full_name" class="form-control" required>
  </div>

  <div class="col-md-6">
    <label class="form-label">Email Address</label>
    <input type="email" name="email" class="form-control" required>
  </div>

  <div class="col-md-6">
    <label class="form-label">Pet Type</label>
    <select name="pet_type" class="form-select" required>
      <option value="">Choose Type</option>
      <option>Dog</option>
      <option>Cat</option>
    </select>
  </div>

  <div class="col-md-6">
    <label class="form-label">Preferred Vet's</label>
    <select class="form-select" name="doctor_id" required>
      <option value="">Choose Vet's</option>
      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
        }
      }
      ?>
    </select>
  </div>

  <div class="col-12">
    <label class="form-label">Describe Your Pet's Problem</label>
    <textarea name="problem" class="form-control" rows="4" required></textarea>
  </div>

  <div class="col-12 text-center">
    <button type="submit" class="btn btn-success btn-lg">
      <i class="bi bi-send me-1"></i> Submit Request
    </button>
  </div>

</form>

<!-- User Requests Table -->
<?php if(!empty($requests)): ?>
<div class="table-wrapper">
  <h3 class="mt-5">Your Previous Requests</h3>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Pet Type</th>
          <th>Vet</th>
          <th>Problem</th>
          <th>Reply</th>
          <th>Reply Date</th>
          <th>Request Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($requests as $i => $req): ?>
        <tr>
          <td><?php echo $i+1; ?></td>
          <td><?php echo $req['pet_type']; ?></td>
          <td><?php echo $req['doctor_name']; ?></td>
          <td><?php echo nl2br($req['problem']); ?></td>
          <td><?php echo nl2br($req['reply_from_doctor']); ?></td>
          <td><?php echo $req['reply_date'] ? date('d-M-Y h:i A', strtotime($req['reply_date'])) : '-'; ?></td>
          <td><?php echo date('d-M-Y h:i A', strtotime($req['created_at'])); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

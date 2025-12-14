<?php
session_start();
include 'db_connect.php';

// ধরলাম doctor login হয়ে $_SESSION['doctor_id'] আছে
$doctor_id = $_SESSION['doctor_id'] ?? 1; // demo purpose
date_default_timezone_set("Asia/Dhaka");

// ------------------ Save Reply ------------------
if(isset($_POST['submit_reply'])){
    $id = $_POST['id'];
    $reply = $_POST['reply'];
    $date = date('Y-m-d H:i:s');

    $sql = "UPDATE contact_vet 
            SET reply_from_doctor='$reply', reply_date='$date' 
            WHERE id='$id' AND doctor_id='$doctor_id'";
    $conn->query($sql);
    echo "<script>alert('Reply submitted!'); window.location.href='';</script>"; // reload page
}

// ------------------ Fetch Requests WITHOUT reply ------------------
$sql = "SELECT * FROM contact_vet 
        WHERE doctor_id='$doctor_id' AND reply_from_doctor IS NULL 
        ORDER BY created_at DESC";
$requests = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Doctor Dashboard | PetCareAI</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{font-family:'Poppins',sans-serif;}
.hero{
  background:url('images/vet consult.jpg') center/cover no-repeat;
  height:40vh;
  display:flex;
  align-items:center;
  justify-content:center;
  text-align:center;
  color:white;
}
.card-reply{margin-bottom:20px;}
textarea{resize:none;}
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
        <li class="nav-item"><a class="nav-link active" href="vet-dashboard.php">Home</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="hero">
<div class="container">
  <h2 class="text-center mb-4">Talk to User's</h2>
  <p class="text-center lead">
      Communicate with users easily and manage all conversations from one place.
    </p>
</div>
</section>

<section class="py-5">
<div class="container">

<?php
if($requests->num_rows>0){
    while($row = $requests->fetch_assoc()){
?>
<div class="card card-reply shadow-sm">
  <div class="card-body">
    <p><strong>Name:</strong> <?php echo $row['full_name']; ?></p>
    <p><strong>Email:</strong> <?php echo $row['email']; ?></p>
    <p><strong>Pet Type:</strong> <?php echo $row['pet_type']; ?></p>
    <p><strong>Problem:</strong> <?php echo nl2br($row['problem']); ?></p>

    <form method="POST" class="mt-2">
      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
      <textarea name="reply" class="form-control mb-2" rows="2" placeholder="Write your reply here..."></textarea>
      <button type="submit" name="submit_reply" class="btn btn-primary btn-sm">Submit Reply</button>
    </form>
  </div>
</div>
<?php
    }
}else{
    echo '<p class="text-center">No pending requests assigned to you.</p>';
}
?>

</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

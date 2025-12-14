<?php
include "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $user_name = $_POST['user_name'];
  $pet_name = $_POST['pet_name'];
  $address = $_POST['address'];
  $email = $_POST['email'];
  $pet_about = $_POST['pet_about'];

  // File upload
  $photo = $_FILES['photo']['name'];
  $tmp_name = $_FILES['photo']['tmp_name'];
  $upload_dir = "../uploads/";
  if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
  }
  $photo_path = $upload_dir . time() . "_" . $photo;
  move_uploaded_file($tmp_name, $photo_path);

  $sql = "INSERT INTO contest_entries (user_name, pet_name, address, email, pet_about, photo) 
            VALUES ('$user_name','$pet_name','$address','$email','$pet_about','$photo_path')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Your entry has been submitted successfully!'); window.location='cutest-pets-contest.php';</script>";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>





<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cutest Pets Contest | PetCareAI</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }

    .hero-section {
      position: relative;
      background: url('https://hips.hearstapps.com/hmg-prod/images/bengal-cat-resting-on-the-floor-in-the-living-room-royalty-free-image-1724778363.jpg?crop=0.669xw:1.00xh;0.0166xw,0&resize=980:*') center/cover no-repeat;
      height: 40vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
    }

    .hero-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
    }

    .hero-content {
      position: relative;
      z-index: 1;
    }

    .section-title {
      font-weight: 600;
      margin-bottom: 1rem;
    }

    .contest-card img {
      border-radius: 10px;
      height: 250px;
      object-fit: cover;
    }

    .rules-list li {
      margin-bottom: 8px;
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="#"><img
          src="images/PetCare Logo.jpg"
          alt="Logo"
          width="40"
          height="40"
          class="me-2" />PetCareAI</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div
        class="collapse navbar-collapse justify-content-end"
        id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="user-dashboard.php">Home</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h1 class="display-4 fw-bold">Cutest Pets Contest</h1>
      <p class="lead">Enter your adorable pet and win amazing prizes!</p>
      <a href="#contestForm" class="btn btn-warning btn-lg mt-3"><i class="bi bi-trophy-fill me-1"></i>Join Now</a>
    </div>
  </section>

  <!-- Contest Details -->
  <section class="py-5">
    <div class="container">
      <h2 class="section-title text-center">About the Contest</h2>
      <p class="text-center text-muted mb-4">We're on the hunt for the most adorable pets! Share your pet's best photo and stand a chance to win exclusive gift vouchers.</p>

      <div class="row justify-content-center">
        <div class="col-md-6">
          <h5 class="fw-semibold">Contest Rules:</h5>
          <ul class="rules-list">
            <li>Each participant can submit only one photo.</li>
            <li>The pet must be your own.</li>
            <li>No editing or filters that change the pet's appearance.</li>
            <li>Winners will be announced on our website.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Submission Form -->
  <section id="contestForm" class="bg-light py-5">
    <div class="container">
      <h2 class="section-title text-center">Submit Your Entry</h2>
      <form class="mt-4 mx-auto" style="max-width: 600px;" enctype="multipart/form-data" method="POST" action="cutest-pets-contest.php">
        <div class="mb-3">
          <label class="form-label">Your Name</label>
          <input type="text" class="form-control" name="user_name" placeholder="Enter full name" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Pet's Name</label>
          <input type="text" class="form-control" name="pet_name" placeholder="Enter pet's name" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Your Address</label>
          <input type="text" class="form-control" name="address" placeholder="Enter Your Address" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-control" name="email" placeholder="Enter email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Write something about your pet</label>
          <input type="text" class="form-control" name="pet_about" placeholder="About your pet" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Upload Pet Photo</label>
          <input type="file" class="form-control" name="photo" accept="image/*" required>
        </div>
        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send-fill me-1"></i>Submit Entry</button>
      </form>

    </div>
  </section>

  <!-- Previous Winners Slider -->
  <section class="py-5">
  <div class="container">
    <h2 class="section-title text-center">Previous Winners</h2>

    <!-- Bootstrap Carousel -->
    <div id="winnersCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <?php
        include "db_connect.php";

        $sql = "SELECT * FROM contest_entries WHERE status='Approved' ORDER BY created_at DESC";
        $result = $conn->query($sql);

        $active = "active"; // প্রথম item active হবে
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()){
                echo '
                <div class="carousel-item '.$active.'">
                  <div class="d-flex justify-content-center">
                    <div class="card contest-card text-center" style="width:200px;">
                      <img src="'.$row['photo'].'" class="card-img-top" style="height:150px; object-fit:cover; border-radius:10px;" alt="'.$row['pet_name'].'">
                      <div class="card-body p-2">
                        <h5 class="mt-2">'.$row['pet_name'].'</h5>
                        <p class="text-muted">'.substr($row['created_at'],0,10).'</p>
                      </div>
                    </div>
                  </div>
                </div>
                ';
                $active = ""; // প্রথমের পর active আর লাগবে না
            }
        } else {
            echo '<p class="text-center">No winners yet.</p>';
        }
        ?>
      </div>

      <!-- Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#winnersCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#winnersCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </div>
</section>
<style>
  .contest-card img {
  border-radius: 10px;
}
.carousel-item {
  padding: 0 10px;
}

</style>




  <!-- Footer -->
  <footer class="bg-primary text-white text-center py-4">
    <p class="mb-0">&copy; 2025 PetCareAI. All Rights Reserved.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
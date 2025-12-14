<?php
include "db_connect.php";
session_start();
$user_id = $_SESSION['user_id'];

$serial_number = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $preferred_date = $_POST['preferred_date'];

    // ১. ওই দিন কতজন apply করেছে তা খুঁজে বের করা
    $check_sql = "SELECT COUNT(*) AS total FROM vaccine_apply WHERE preferred_date='$preferred_date'";
    $check_result = $conn->query($check_sql);
    $row = $check_result->fetch_assoc();

    if ($row["total"] >= 2) {
        echo "<script>alert('Sorry! Only 2 applications allowed for today.');</script>";
    } else {
        $serial_number = $row["total"] + 1; // এই তারিখে পরবর্তী serial number

        $owner = $_POST["owner_name"];
        $pet = $_POST["pet_name"];
        $type = $_POST["pet_type"];
        $age = $_POST["pet_age"];
        $vaccine = $_POST["vaccine_type"];
        $date = $_POST["preferred_date"];
        $email = $_POST["email"];
        $phone = $_POST["contact_phone"];

        $insert = "INSERT INTO vaccine_apply 
            (user_id, owner_name, pet_name, pet_type, pet_age, vaccine_type, preferred_date, email, contact_phone, serial_number)
            VALUES ('$user_id','$owner', '$pet', '$type', '$age', '$vaccine', '$date', '$email', '$phone', '$serial_number')";

        if ($conn->query($insert)) {
            echo "<script>alert('Successfully Applied! Your Serial Number: $serial_number');</script>";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <title>Pet Vaccine Apply</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>

        body {
      background: url("images/background.jpg") no-repeat center center fixed;
      background-size: cover;
    }
        .section-title {
            font-weight: 700;
        }

        .vaccine-card {
            border-radius: 10px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            
        }

        .vaccine-card img {
            height: 150px;
            width: 100%;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="images/PetCare Logo.jpg" alt="Logo" width="40" height="40" class="me-2" />
                PetCareAI
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="user-dashboard.php">Home</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ================= SECTION 1: FORM ================= -->
    <div class="container my-5">
        <h2 class="text-center section-title mb-4">Apply for Pet Vaccination</h2>

        <div class="card shadow p-4">
            <form method="POST">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Owner Name</label>
                        <input type="text" class="form-control" name="owner_name" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pet Name</label>
                        <input type="text" class="form-control" name="pet_name" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pet Type</label>
                        <select class="form-select" name="pet_type" id="petType" required>
                            <option value="">Select</option>
                            <option value="Dog">Dog</option>
                            <option value="Cat">Cat</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pet Age</label>
                        <input type="text" class="form-control" name="pet_age" placeholder="e.g., 8 months / 2 years" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Vaccine Type</label>
                        <select class="form-select" id="vaccineType" name="vaccine_type" required>
                            <option value="">Select Pet Type First</option>
                        </select>
                    </div>

                    <script>
                        document.getElementById("petType").addEventListener("change", function() {
                            const v = document.getElementById("vaccineType");
                            v.innerHTML = "";

                            if (this.value === "Dog") {
                                v.innerHTML += "<option>Rabies</option>";
                                v.innerHTML += "<option>Distemper</option>";
                                v.innerHTML += "<option>Parvovirus</option>";
                                v.innerHTML += "<option>Adenovirus</option>";
                                v.innerHTML += "<option>Bordetella</option>";
                                v.innerHTML += "<option>Canine Influenza</option>";
                            }
                            if (this.value === "Cat") {
                                v.innerHTML += "<option>Rabies</option>";
                                v.innerHTML += "<option>Feline Distemper</option>";
                                v.innerHTML += "<option>Calicivirus</option>";
                                v.innerHTML += "<option>Feline Leukemia Virus</option>";
                                v.innerHTML += "<option>Bordetella</option>";
                            }
                        });
                    </script>

                    <div class="col-md-6">
                        <label class="form-label">Preferred Date</label>
                        <input type="date" class="form-control" name="preferred_date" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact Phone</label>
                        <input type="text" class="form-control" name="contact_phone" required>
                    </div>

                </div>

                <button class="btn btn-primary w-100 mt-4">Submit Application</button>
            </form>
        </div>
    </div>

    <!-- ================= SECTION 2: VACCINES FOR DOGS ================= -->
    <div class="container my-5">
        <h3 class="section-title mb-4">Vaccines for Dogs</h3>

        <div class="row g-3">

            <!-- Rabies -->
            <div class='col-md-4'>
                <div class='card p-3 shadow-sm vaccine-card'>
                    <!-- Image -->
                    <img src="images/rabies.jpg" class="img-fluid mb-2" style="height:150px; width:420px; object-fit:cover; border-radius:8px;">

                    <h5>Rabies</h5>
                    <p><strong>বয়স/ডোজ:</strong> ৩ মাস থেকে ১ ডোজ</p>
                    <p><strong>বুস্টার:</strong> প্রতি বছর</p>
                    <p class='text-muted'><strong>কাজ:</strong> প্রাণঘাতী ভাইরাস প্রতিরোধ</p>
                    <p><strong>💵 মূল্য:</strong> <span class="fw-bold text-primary">৪০০ টাকা</span></p>

                </div>
            </div>

            <!-- Distemper -->
            <div class='col-md-4'>
                <div class='card p-3 shadow-sm vaccine-card'>
                    <!-- Image -->
                    <img src="images/Distemper.jpg" class="img-fluid mb-2" style="height:150px; width:420px; object-fit:cover; border-radius:8px;">

                    <h5>Distemper</h5>
                    <p><strong>বয়স/ডোজ:</strong> ৬–১৬ সপ্তাহে ৩ ডোজ, বড় কুকুরে ২ ডোজ (৩–৪ সপ্তাহ অন্তর)</p>
                    <p><strong>বুস্টার:</strong> ১ বছরের পরে, এরপর প্রতি ৩ বছরে</p>
                    <p class='text-muted'><strong>কাজ:</strong> শ্বাসনালী, হজমতন্ত্র ও মস্তিষ্ক সংক্রমণ প্রতিরোধ</p>
                    <p><strong>💵 মূল্য:</strong> <span class="fw-bold text-primary">৭০০ টাকা</span></p>
                </div>
            </div>

            <!-- Parvovirus -->
            <div class='col-md-4'>
                <div class='card p-3 shadow-sm vaccine-card'>
                    <!-- Image -->
                    <img src="images/Parvovirus.webp" class="img-fluid mb-2" style="height:150px; width:420px; object-fit:cover; border-radius:8px;">

                    <h5>Parvovirus</h5>
                    <p><strong>বয়স/ডোজ:</strong> ৬–১৬ সপ্তাহে ৩ ডোজ, বড় কুকুরে ২ ডোজ (৩–৪ সপ্তাহ অন্তর)</p>
                    <p><strong>বুস্টার:</strong> ১ বছরের পরে, এরপর প্রতি ৩ বছরে</p>
                    <p class='text-muted'><strong>কাজ:</strong> অন্ত্রের গুরুতর সংক্রমণ প্রতিরোধ</p>
                    <p><strong>💵 মূল্য:</strong> <span class="fw-bold text-primary">৬০০ টাকা</span></p>
                </div>
            </div>

            <!-- Adenovirus -->
            <div class='col-md-4'>
                <div class='card p-3 shadow-sm vaccine-card'>
                    <!-- Image -->
                    <img src="images/Adenovirus.jpg" class="img-fluid mb-2" style="height:150px; width:420px; object-fit:cover; border-radius:8px;">

                    <h5>Adenovirus</h5>
                    <p><strong>বয়স/ডোজ:</strong> ৬–১৬ সপ্তাহে ৩ ডোজ, বড় কুকুরে ২ ডোজ (৩–৪ সপ্তাহ অন্তর)</p>
                    <p><strong>বুস্টার:</strong> ১ বছরের পরে, এরপর প্রতি ৩ বছরে</p>
                    <p class='text-muted'><strong>কাজ:</strong> কাশি ও শ্বাসনালীর সংক্রমণ প্রতিরোধ</p>
                    <p><strong>💵 মূল্য:</strong> <span class="fw-bold text-primary">৪৫০ টাকা</span></p>
                </div>
            </div>

            <!-- Bordetella -->
            <div class='col-md-4'>
                <div class='card p-3 shadow-sm vaccine-card'>
                    <!-- Image -->
                    <img src="images/Bordetella.jpg" class="img-fluid mb-2" style="height:150px; width:420px; object-fit:cover; border-radius:8px;">

                    <h5>Bordetella</h5>
                    <p><strong>বয়স/ডোজ:</strong> ভ্যাকসিন প্রকার অনুযায়ী ১–২ ডোজ</p>
                    <p><strong>বুস্টার:</strong> প্রতি বছর (উচ্চ ঝুঁকিতে ৬ মাসে)</p>
                    <p class='text-muted'><strong>কাজ:</strong> কুকুরের কাশি ও শ্বাসনালী সংক্রমণ প্রতিরোধ</p>
                    <p><strong>💵 মূল্য:</strong> <span class="fw-bold text-primary">৫০০ টাকা</span></p>
                </div>
            </div>

            <!-- Canine Influenza -->
            <div class='col-md-4'>
                <div class='card p-3 shadow-sm vaccine-card'>
                    <!-- Image -->
                    <img src="images/Canine influenza.webp" class="img-fluid mb-2" style="height:150px; width:420px; object-fit:cover; border-radius:8px;">

                    <h5>Canine Influenza</h5>
                    <p><strong>বয়স/ডোজ:</strong> ৬–৮ সপ্তাহ থেকে ১ ডোজ, ২–৪ সপ্তাহ পরে দ্বিতীয় ডোজ</p>
                    <p><strong>বুস্টার:</strong> প্রতি বছর</p>
                    <p class='text-muted'><strong>কাজ:</strong> কুকুরের ইনফ্লুয়েঞ্জা প্রতিরোধ</p>
                    <p><strong>💵 মূল্য:</strong> <span class="fw-bold text-primary">৫০০ টাকা</span></p>
                </div>
            </div>

        </div>
    </div>


    <!-- ================= SECTION 3: VACCINES FOR CATS ================= -->
    <div class="container my-5">
        <h3 class="section-title mb-4">Vaccines for Cats</h3>

        <div class="row g-3">

            <!-- Rabies -->
            <div class='col-md-4'>
                <div class='card p-3 shadow-sm vaccine-card'>
                    <!-- Image -->
                    <img src="images/rabies.jpg" class="img-fluid mb-2" style="height:150px; width:420px; object-fit:cover; border-radius:8px;">

                    <h5>Rabies</h5>
                    <p><strong>বয়স/ডোজ:</strong> ৩ মাস থেকে ১ ডোজ</p>
                    <p><strong>বুস্টার:</strong> প্রতি বছর</p>
                    <p class='text-muted'><strong>কাজ:</strong> প্রাণঘাতী ভাইরাস প্রতিরোধ</p>
                    <p><strong>💵 মূল্য:</strong> <span class="fw-bold text-primary">৪০০ টাকা</span></p>
                </div>
            </div>

            <!-- Feline Distemper -->
            <div class='col-md-4'>
                <div class='card p-3 shadow-sm vaccine-card'>
                    <!-- Image -->
                    <img src="images/Feline Distemperr.jpg" class="img-fluid mb-2" style="height:150px; width:420px; object-fit:cover; border-radius:8px;">

                    <h5>Feline Distemper</h5>
                    <p><strong>বয়স/ডোজ:</strong> ৬ সপ্তাহ থেকে; প্রতি ৩–৪ সপ্তাহে ১৬–২০ সপ্তাহ পর্যন্ত</p>
                    <p><strong>বুস্টার:</strong> ১ বছরের পরে, এরপর প্রতি ৩ বছরে</p>
                    <p class='text-muted'><strong>কাজ:</strong> বমি-ডায়রিয়া ও মৃত্যুর ঝুঁকি কমায়</p>
                    <p><strong>💵 মূল্য:</strong> <span class="fw-bold text-primary">৪৫০ টাকা</span></p>
                </div>
            </div>

            <!-- Calicivirus -->
            <div class='col-md-4'>
                <div class='card p-3 shadow-sm vaccine-card'>
                    <!-- Image -->
                    <img src="images/Calicivirus.jpg" class="img-fluid mb-2" style="height:150px; width:420px; object-fit:cover; border-radius:8px;">

                    <h5>Calicivirus</h5>
                    <p><strong>বয়স/ডোজ:</strong> ৬–১৬ সপ্তাহে ৩ ডোজ, বড় কুকুরে ২ ডোজ (৩–৪ সপ্তাহ অন্তর)</p>
                    <p><strong>বুস্টার:</strong> ১ বছরের পরে, এরপর প্রতি ৩ বছরে</p>
                    <p class='text-muted'><strong>কাজ:</strong> কাশি, জ্বর, মুখে ঘা, জয়েন্ট পেইন প্রতিরোধ;</p>
                    <p><strong>💵 মূল্য:</strong> <span class="fw-bold text-primary">৪৫০ টাকা</span></p>
                </div>
            </div>

            <!-- Feline Leukemia Virus -->
            <div class='col-md-4'>
                <div class='card p-3 shadow-sm vaccine-card'>
                    <!-- Image -->
                    <img src="images/Feline Distemper.jpg" class="img-fluid mb-2" style="height:150px; width:420px; object-fit:cover; border-radius:8px;">

                    <h5>Feline Leukemia Virus</h5>
                    <p><strong>বয়স/ডোজ:</strong> ৮ সপ্তাহ থেকে ১ম ডোজ; ৩–৪ সপ্তাহ পরে ২য় ডোজ</p>
                    <p><strong>বুস্টার:</strong> ১ বছর পরে; ঘরের বাইরে না গেলে আর প্রয়োজন নেই; ঝুঁকিপূর্ণ হলে বছরে ১ বার</p>
                    <p class='text-muted'><strong>কাজ:</strong> ক্যান্সার, রোগ প্রতিরোধক্ষমতা হ্রাস প্রতিরোধ</p>
                    <p><strong>💵 মূল্য:</strong> <span class="fw-bold text-primary">৫০০ টাকা</span></p>
                </div>
            </div>

            <!-- Bordetella -->
            <div class='col-md-4'>
                <div class='card p-3 shadow-sm vaccine-card'>
                    <!-- Image -->
                    <img src="images/Bordetella.jpg" class="img-fluid mb-2" style="height:150px; width:420px; object-fit:cover; border-radius:8px;">

                    <h5>Bordetella</h5>
                    <p><strong>বয়স/ডোজ:</strong> ভ্যাকসিন প্রকার অনুযায়ী ১–২ ডোজ</p>
                    <p><strong>বুস্টার:</strong> প্রতি বছর (উচ্চ ঝুঁকিতে ৬ মাসে)</p>
                    <p class='text-muted'><strong>কাজ:</strong> কুকুরের কাশি ও শ্বাসনালী সংক্রমণ প্রতিরোধ</p>
                    <p><strong>💵 মূল্য:</strong> <span class="fw-bold text-primary">৫০০ টাকা</span></p>
                </div>
            </div>

        </div>
    </div>

</body>

</html>
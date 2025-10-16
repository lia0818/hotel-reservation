<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel Reservation</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .room-image {
      height: 250px;
      object-fit: cover;
      width: 100%;
    }
    .card {
      height: 100%;
    }
    .card-body {
      display: flex;
      flex-direction: column;
    }
    .card-text {
      flex-grow: 1;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="index.php">MyHotel</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>

          <?php if (isset($_SESSION['user'])): ?>
            <!-- Menu khusus kalau user sudah login -->
            <li class="nav-item"><a class="nav-link" href="booking.php">Booking</a></li>
            <li class="nav-item"><a class="nav-link" href="reserve.php">Reserve</a></li>
            <li class="nav-item"><a class="nav-link" href="tampilan_payment.php">Payment</a></li>
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
          <?php else: ?>
            <!-- Kalau belum login -->
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section dengan Gambar -->
  <div class="hero-section text-white text-center p-5" style="
    background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.5)), 
                url('hotel1.jpg');
    background-size: cover;
    background-position: center;
    height: 60vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
">
    <h1 class="display-4 fw-bold">Welcome to MyHotel</h1>
    <p class="lead">Your comfort is our priority</p>
    <a href="<?php echo isset($_SESSION['user']) ? 'booking.php' : 'login.php'; ?>" 
       class="btn btn-primary btn-lg mt-3">Book Now</a>
  </div>

  <!-- Rooms Section -->
  <div class="container my-5">
    <h2 class="text-center mb-4">Our Rooms</h2>
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="room1.jpg" class="card-img-top room-image" alt="Standard Room">
          <div class="card-body">
            <h5 class="card-title">Standard Room</h5>
            <p class="card-text">Cozy and affordable for your stay.</p>
            <p><strong>$50 / night</strong></p>
            <a href="<?php echo isset($_SESSION['user']) ? 'reserve.php' : 'login.php'; ?>" class="btn btn-primary mt-auto">Reserve</a>
          </div>
        </div>
      </div>
      
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="room2.jpg" class="card-img-top room-image" alt="Deluxe Room">
          <div class="card-body">
            <h5 class="card-title">Deluxe Room</h5>
            <p class="card-text">Spacious with premium amenities.</p>
            <p><strong>$80 / night</strong></p>
            <a href="<?php echo isset($_SESSION['user']) ? 'reserve.php' : 'login.php'; ?>" class="btn btn-primary mt-auto">Reserve</a>
          </div>
        </div>
      </div>
      
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="room3.jpg" class="card-img-top room-image" alt="Suite">
          <div class="card-body">
            <h5 class="card-title">Suite</h5>
            <p class="card-text">Luxury and comfort for your stay.</p>
            <p><strong>$120 / night</strong></p>
            <a href="<?php echo isset($_SESSION['user']) ? 'reserve.php' : 'login.php'; ?>" class="btn btn-primary mt-auto">Reserve</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center p-3">
    <p>&copy; <?php echo date("Y"); ?> MyHotel. All Rights Reserved.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
session_start();
require_once "Reservation.php";
require_once "Room.php";

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$reservation = new Reservation();
$room = new Room();

// Ambil reservasi user yang login
$user_id = $_SESSION['user']['id'];
$reservations = $reservation->getAll(); // Ini perlu diperbaiki nanti

// ✅ PERBAIKAN: Buat method getByUserId() di Reservation.php dulu
// Untuk sementara, kita filter manual
$user_reservations = [];
foreach ($reservations as $res) {
    if ($res['user_id'] == $user_id) {
        $user_reservations[] = $res;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Saya - Hotel Kita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="home.php">🏨 Hotel Kita</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="home.php">Home</a>
                <a class="nav-link" href="booking.php">Booking</a>
                <a class="nav-link active" href="reserve.php">Reservasi Saya</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-4">Reservasi Saya</h2>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>Booking berhasil!
            </div>
        <?php endif; ?>

        <?php if (!empty($user_reservations)): ?>
            <div class="row">
                <?php foreach($user_reservations as $res): ?>
                <?php $room_detail = $room->getById($res['room_id']); ?>
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Kamar <?php echo $room_detail['room_number']; ?></h5>
                            <p class="card-text">
                                <strong>Check-in:</strong> <?php echo $res['check_in']; ?><br>
                                <strong>Check-out:</strong> <?php echo $res['check_out']; ?><br>
                                <strong>Total:</strong> Rp <?php echo number_format($res['total_price'], 0, ',', '.'); ?>
                            </p>
                            <span class="badge bg-<?php 
                                if($res['status'] == 'confirmed') echo 'success';
                                elseif($res['status'] == 'pending') echo 'warning';
                                else echo 'secondary';
                            ?>">
                                <?php echo ucfirst($res['status']); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle fa-2x mb-3"></i>
                <h5>Belum ada reservasi</h5>
                <p>Yuk booking kamar favoritmu sekarang!</p>
                <a href="booking.php" class="btn btn-primary">Booking Sekarang</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
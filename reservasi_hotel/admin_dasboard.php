<?php
require_once "check_admin.php";
require_once "User.php";
require_once "Room.php";
require_once "Reservation.php";

// Buat object
$user = new User();
$room = new Room();
$reservation = new Reservation();

// Ambil data statistik dari database - METHOD YANG SESUAI
$total_rooms = $room->getTotalRoomsCount();           // ✅ Method yang benar
$available_rooms = $room->getAvailableRoomsCount();   // ✅ Method yang benar

// Untuk data reservasi, kita ambil semua lalu filter manual
// (karena di Reservation.php-mu belum ada method khusus)
$all_reservations = $reservation->getAll();
$today = date('Y-m-d');

// Hitung reservasi hari ini
$today_reservations = 0;
foreach ($all_reservations as $res) {
    if ($res['check_in'] == $today) {
        $today_reservations++;
    }
}

// Hitung pembayaran pending
$pending_payments = 0;
foreach ($all_reservations as $res) {
    if ($res['status'] == 'pending') {
        $pending_payments++;
    }
}

// Ambil 5 reservasi terbaru
$recent_reservations = array_slice($all_reservations, 0, 5);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Hotel Reservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .card {
            transition: transform 0.2s;
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .card:hover {
            transform: translateY(-2px);
        }
        .stat-card {
            color: white;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <!-- Simple Header -->
        <nav class="navbar navbar-dark bg-dark">
            <div class="container">
                <span class="navbar-brand">🏨 Admin Hotel</span>
                <div class="d-flex align-items-center">
                    <span class="text-light me-3">Halo, <?php echo $_SESSION['user']['name']; ?></span>
                    <a href="../logout.php" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </div>
            </div>
        </nav>

        <div class="container mt-4">
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Total Kamar</h6>
                                    <h3><?php echo $total_rooms; ?></h3>
                                </div>
                                <i class="fas fa-bed fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Kamar Tersedia</h6>
                                    <h3><?php echo $available_rooms; ?></h3>
                                </div>
                                <i class="fas fa-door-open fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Reservasi Hari Ini</h6>
                                    <h3><?php echo $today_reservations; ?></h3>
                                </div>
                                <i class="fas fa-calendar-day fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Pembayaran Pending</h6>
                                    <h3><?php echo $pending_payments; ?></h3>
                                </div>
                                <i class="fas fa-clock fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Quick Actions</h5>
                            <div class="row">
                                <div class="col-md-2 mb-2">
                                    <a href="manage_room.php" class="btn btn-primary w-100">
                                        <i class="fas fa-bed me-2"></i>Kelola Kamar
                                    </a>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <a href="manage_reservations.php" class="btn btn-success w-100">
                                        <i class="fas fa-calendar me-2"></i>Reservasi
                                    </a>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <a href="manage_payment.php" class="btn btn-warning w-100">
                                        <i class="fas fa-credit-card me-2"></i>Pembayaran
                                    </a>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <a href="reports.php" class="btn btn-info w-100">
                                        <i class="fas fa-chart-bar me-2"></i>Laporan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Reservations -->
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Reservasi Terbaru</h5>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Customer</th>
                                            <th>Kamar</th>
                                            <th>Check-in</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($recent_reservations)): ?>
                                            <?php foreach($recent_reservations as $res): ?>
                                            <tr>
                                                <td>#<?php echo $res['id']; ?></td>
                                                <td><?php echo $res['customer'] ?? 'User #' . $res['user_id']; ?></td>
                                                <td><?php echo $res['room_number'] ?? 'Room #' . $res['room_id']; ?></td>
                                                <td><?php echo $res['check_in']; ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        if($res['status'] == 'confirmed') echo 'success';
                                                        elseif($res['status'] == 'pending') echo 'warning';
                                                        else echo 'danger';
                                                    ?>">
                                                        <?php echo $res['status']; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" class="text-center">Tidak ada reservasi</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Status Kamar</h5>
                            <div class="mb-3">
                                <span class="badge bg-success">Available</span>
                                <span class="ms-2"><?php echo $available_rooms; ?> kamar</span>
                            </div>
                            <div class="mb-3">
                                <span class="badge bg-warning">Booked</span>
                                <span class="ms-2"><?php echo $total_rooms - $available_rooms; ?> kamar</span>
                            </div>
                            <div>
                                <span class="badge bg-secondary">Maintenance</span>
                                <span class="ms-2">0 kamar</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
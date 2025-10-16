<?php
session_start();
require_once "User.php";
require_once "Room.php";
require_once "Reservation.php"; // ✅ TAMBAHKAN INI

// Redirect jika belum login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$room = new Room();
$available_rooms = $room->getAvailableRooms();
$message = "";

// Proses booking
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $room_id = $_POST['room_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guests = $_POST['guests'];
    
    // ✅ PERBAIKAN 1: 'R' kapital dan method yang benar
    $reservation = new Reservation(); // BUKAN reservation()
    
    // Hitung total harga
    $room_detail = $room->getById($room_id);
    $check_in_date = new DateTime($check_in);
    $check_out_date = new DateTime($check_out);
    $nights = $check_in_date->diff($check_out_date)->days;
    $total_price = $nights * $room_detail['price_per_night'];
    
    // ✅ PERBAIKAN 2: Panggil method create() yang benar
    $result = $reservation->create($_SESSION['user']['id'], $room_id, $check_in, $check_out, $total_price);
    
    if ($result) {
        // ✅ PERBAIKAN 3: Redirect ke halaman konfirmasi
        header("Location: reserve.php?success=1");
        exit;
    } else {
        $message = "Booking gagal! Silakan coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Kamar - Hotel Reservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .room-card {
            transition: transform 0.2s;
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .room-card:hover {
            transform: translateY(-5px);
        }
        .room-image {
            height: 200px;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
        }
        .price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #28a745;
        }
        .form-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="home.php">🏨 Hotel Kita</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="home.php">Home</a>
                <a class="nav-link active" href="booking.php">Booking</a>
                <a class="nav-link" href="reserve.php">Reservasi Saya</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-4">Booking Kamar Hotel</h2>
        
        <?php if (!empty($message)): ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- Form Pencarian -->
        <div class="form-container">
            <h5><i class="fas fa-search me-2"></i>Cari Kamar Tersedia</h5>
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label>Check-in</label>
                    <input type="date" name="check_in" class="form-control" required 
                           min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-md-3">
                    <label>Check-out</label>
                    <input type="date" name="check_out" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label>Jumlah Tamu</label>
                    <select name="guests" class="form-control">
                        <option value="1">1 Orang</option>
                        <option value="2">2 Orang</option>
                        <option value="3">3 Orang</option>
                        <option value="4">4 Orang</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                </div>
            </form>
        </div>

        <!-- Daftar Kamar -->
        <h4 class="mb-3">Kamar Tersedia</h4>
        <div class="row">
            <?php foreach($available_rooms as $room): ?>
            <div class="col-md-4">
                <div class="card room-card">
                    <img src="<?php echo $room['image'] ? 'uploads/' . $room['image'] : 'https://via.placeholder.com/300x200?text=Room+Image'; ?>" 
                         class="card-img-top room-image" alt="Kamar <?php echo $room['room_number']; ?>">
                    <div class="card-body">
                        <h5 class="card-title">Kamar <?php echo $room['room_number']; ?></h5>
                        <p class="card-text">
                            <span class="badge bg-<?php 
                                if($room['room_type'] == 'suite') echo 'warning';
                                elseif($room['room_type'] == 'deluxe') echo 'info';
                                else echo 'secondary';
                            ?>">
                                <?php echo ucfirst($room['room_type']); ?>
                            </span>
                        </p>
                        <p class="card-text">
                            <i class="fas fa-user me-1"></i> <?php echo $room['capacity']; ?> Orang<br>
                            <i class="fas fa-wifi me-1"></i> Free WiFi<br>
                            <i class="fas fa-tv me-1"></i> TV LED
                        </p>
                        <p class="card-text"><?php echo $room['description']; ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price">Rp <?php echo number_format($room['price_per_night'], 0, ',', '.'); ?>/malam</span>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" 
                                    data-bs-target="#bookModal<?php echo $room['id']; ?>">
                                <i class="fas fa-calendar-plus me-1"></i>Book Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Booking -->
            <div class="modal fade" id="bookModal<?php echo $room['id']; ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Booking Kamar <?php echo $room['room_number']; ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST">
                            <div class="modal-body">
                                <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
                                
                                <div class="mb-3">
                                    <label>Check-in Date</label>
                                    <input type="date" name="check_in" class="form-control" required 
                                           min="<?php echo date('Y-m-d'); ?>">
                                </div>
                                <div class="mb-3">
                                    <label>Check-out Date</label>
                                    <input type="date" name="check_out" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Jumlah Tamu</label>
                                    <select name="guests" class="form-control" required>
                                        <?php for($i = 1; $i <= $room['capacity']; $i++): ?>
                                            <option value="<?php echo $i; ?>"><?php echo $i; ?> Orang</option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="alert alert-info">
                                    <strong>Total Estimasi:</strong><br>
                                    <span id="priceDisplay<?php echo $room['id']; ?>">Rp 0</span>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Lanjut Booking</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($available_rooms)): ?>
            <div class="alert alert-warning text-center">
                <h5>Maaf, tidak ada kamar yang tersedia saat ini.</h5>
                <p>Silakan coba tanggal yang berbeda atau hubungi kami.</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Hitung harga otomatis berdasarkan jumlah malam
        function calculatePrice(roomId, pricePerNight) {
            const checkIn = document.querySelector('#bookModal' + roomId + ' [name="check_in"]');
            const checkOut = document.querySelector('#bookModal' + roomId + ' [name="check_out"]');
            const priceDisplay = document.getElementById('priceDisplay' + roomId);
            
            function updatePrice() {
                if (checkIn.value && checkOut.value) {
                    const checkInDate = new Date(checkIn.value);
                    const checkOutDate = new Date(checkOut.value);
                    const nights = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24));
                    
                    if (nights > 0) {
                        const totalPrice = nights * pricePerNight;
                        priceDisplay.textContent = 'Rp ' + totalPrice.toLocaleString('id-ID') + ' (' + nights + ' malam)';
                    }
                }
            }
            
            checkIn.addEventListener('change', updatePrice);
            checkOut.addEventListener('change', updatePrice);
        }
        
        // Initialize calculation for each room
        <?php foreach($available_rooms as $room): ?>
            calculatePrice(<?php echo $room['id']; ?>, <?php echo $room['price_per_night']; ?>);
        <?php endforeach; ?>
    </script>
</body>
</html>
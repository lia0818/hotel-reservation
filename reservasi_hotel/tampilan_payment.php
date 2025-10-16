<?php
session_start();
// Include yang benar - pastikan file ada
require_once "config.php";
require_once "Payment.php";
require_once "Reservation.php";

// Redirect jika belum login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Inisialisasi object
$payment = new Payment();
$reservation = new Reservation();
$message = "";

// Ambil data reservasi user yang status pending
$user_reservations = [];
if (method_exists($reservation, 'getByUserId')) {
    $user_reservations = $reservation->getByUserId($_SESSION['user']['id']);
}

// Proses pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reservation_id'])) {
    $reservation_id = $_POST['reservation_id'];
    $payment_method = $_POST['payment_method'];
    
    // Cari reservasi yang dipilih
    $selected_reservation = null;
    foreach ($user_reservations as $res) {
        if ($res['id'] == $reservation_id && $res['status'] == 'pending') {
            $selected_reservation = $res;
            break;
        }
    }
    
    if ($selected_reservation) {
        // Buat pembayaran
        $result = $payment->create(
            $reservation_id, 
            $selected_reservation['total_price'], 
            $payment_method, 
            'pending' // Status awal pending
        );
        
        if ($result) {
            $message = "success:Pembayaran berhasil! Menunggu verifikasi admin.";
        } else {
            $message = "error:Pembayaran gagal! Silakan coba lagi.";
        }
    } else {
        $message = "error:Reservasi tidak valid atau sudah diproses.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Hotel Reservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .payment-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .method-card {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .method-card:hover, .method-card.selected {
            border-color: #007bff;
            background-color: #f8f9fa;
        }
        .method-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .reservation-item {
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 15px;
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
                <a class="nav-link" href="booking.php">Booking</a>
                <a class="nav-link" href="reserve.php">Reservasi Saya</a>
                <a class="nav-link active" href="payment.php">Payment</a>
                <a class="nav-link" href="profile.php">Profile</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-4">Pembayaran Reservasi</h2>
        
        <!-- Pesan Status -->
        <?php if (!empty($message)): 
            $message_type = explode(':', $message)[0];
            $message_text = explode(':', $message)[1];
        ?>
            <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?>">
                <?php echo $message_text; ?>
            </div>
        <?php endif; ?>

        <!-- Daftar Reservasi yang Perlu Dibayar -->
        <div class="row">
            <div class="col-md-8">
                <div class="card payment-card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Reservasi Menunggu Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($user_reservations)): 
                            $has_pending = false;
                            foreach($user_reservations as $res): 
                                if ($res['status'] == 'pending'): 
                                    $has_pending = true;
                        ?>
                            <div class="reservation-item">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h6>Reservasi #<?php echo $res['id']; ?></h6>
                                        <p class="mb-1">
                                            <strong>Kamar:</strong> 
                                            <?php echo isset($res['room_number']) ? $res['room_number'] : 'Kamar #' . $res['room_id']; ?> 
                                            (<?php echo isset($res['room_type']) ? ucfirst($res['room_type']) : 'Standard'; ?>)
                                        </p>
                                        <p class="mb-1">
                                            <strong>Check-in:</strong> <?php echo $res['check_in']; ?> | 
                                            <strong>Check-out:</strong> <?php echo $res['check_out']; ?>
                                        </p>
                                        <p class="mb-1"><strong>Tamu:</strong> <?php echo $res['guests'] ?? 1; ?> orang</p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <h5 class="text-success">Rp <?php echo number_format($res['total_price'], 0, ',', '.'); ?></h5>
                                        <span class="badge bg-warning">Menunggu Pembayaran</span>
                                    </div>
                                </div>
                            </div>
                        <?php endif; 
                            endforeach; 
                            
                            if (!$has_pending): ?>
                            <p class="text-muted">Tidak ada reservasi yang menunggu pembayaran.</p>
                            <a href="booking.php" class="btn btn-primary">Booking Kamar</a>
                        <?php endif;
                        
                        else: ?>
                            <p class="text-muted">Tidak ada reservasi.</p>
                            <a href="booking.php" class="btn btn-primary">Booking Kamar</a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Form Pembayaran -->
                <?php 
                $pending_reservations = array_filter($user_reservations, function($res) {
                    return $res['status'] == 'pending';
                });
                
                if (!empty($pending_reservations)): 
                ?>
                <div class="card payment-card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Pilih Metode Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="paymentForm">
                            <div class="mb-3">
                                <label class="form-label">Pilih Reservasi</label>
                                <select name="reservation_id" class="form-control" required>
                                    <option value="">-- Pilih Reservasi --</option>
                                    <?php foreach($pending_reservations as $res): ?>
                                        <option value="<?php echo $res['id']; ?>">
                                            Reservasi #<?php echo $res['id']; ?> - 
                                            Rp <?php echo number_format($res['total_price'], 0, ',', '.'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Metode Pembayaran</label>
                                <div class="row">
                                    <div class="col-md-3 mb-2">
                                        <div class="method-card text-center" onclick="selectMethod('transfer')">
                                            <div class="method-icon text-primary">
                                                <i class="fas fa-university"></i>
                                            </div>
                                            <h6>Transfer Bank</h6>
                                            <input type="radio" name="payment_method" value="transfer" style="display: none;">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="method-card text-center" onclick="selectMethod('credit_card')">
                                            <div class="method-icon text-info">
                                                <i class="fas fa-credit-card"></i>
                                            </div>
                                            <h6>Kartu Kredit</h6>
                                            <input type="radio" name="payment_method" value="credit_card" style="display: none;">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="method-card text-center" onclick="selectMethod('ewallet')">
                                            <div class="method-icon text-success">
                                                <i class="fas fa-mobile-alt"></i>
                                            </div>
                                            <h6>E-Wallet</h6>
                                            <input type="radio" name="payment_method" value="ewallet" style="display: none;">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="method-card text-center" onclick="selectMethod('cash')">
                                            <div class="method-icon text-warning">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </div>
                                            <h6>Cash</h6>
                                            <input type="radio" name="payment_method" value="cash" style="display: none;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info">
                                <h6>Informasi Pembayaran:</h6>
                                <p class="mb-1">• Transfer Bank: BCA 123-456-7890 a.n Hotel Kita</p>
                                <p class="mb-1">• E-Wallet: Dana, OVO, Gopay (0888-1234-5678)</p>
                                <p class="mb-0">• Cash: Bayar langsung di resepsionis</p>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-lock me-2"></i>Bayar Sekarang
                            </button>
                        </form>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar Info -->
            <div class="col-md-4">
                <div class="card payment-card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Status Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="badge bg-warning">Pending</span>
                            <span class="ms-2">Menunggu pembayaran</span>
                        </div>
                        <div class="mb-3">
                            <span class="badge bg-success">Paid</span>
                            <span class="ms-2">Pembayaran berhasil</span>
                        </div>
                        <div class="mb-3">
                            <span class="badge bg-danger">Failed</span>
                            <span class="ms-2">Pembayaran gagal</span>
                        </div>
                        <div class="mb-3">
                            <span class="badge bg-info">Refunded</span>
                            <span class="ms-2">Dana dikembalikan</span>
                        </div>
                    </div>
                </div>

                <div class="card payment-card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Butuh Bantuan?</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><i class="fas fa-phone me-2"></i> 021-1234-5678</p>
                        <p class="mb-2"><i class="fas fa-envelope me-2"></i> support@hotelkita.com</p>
                        <p class="mb-0"><i class="fas fa-clock me-2"></i> 24/7 Customer Service</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectMethod(method) {
            // Remove selected class from all cards
            document.querySelectorAll('.method-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Add selected class to clicked card
            event.currentTarget.classList.add('selected');
            
            // Set radio value
            document.querySelector(`input[value="${method}"]`).checked = true;
        }

        // Form validation
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            const reservationId = document.querySelector('[name="reservation_id"]').value;
            const paymentMethod = document.querySelector('[name="payment_method"]:checked');
            
            if (!reservationId) {
                e.preventDefault();
                alert('Pilih reservasi yang akan dibayar!');
                return;
            }
            
            if (!paymentMethod) {
                e.preventDefault();
                alert('Pilih metode pembayaran!');
                return;
            }
        });
    </script>
</body>
</html>
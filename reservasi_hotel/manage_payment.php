<?php
require_once "check_admin.php";
require_once "Payment.php";
require_once "Reservation.php";

$payment = new Payment();
$reservation = new Reservation();

$payments = $payment->getAll();
$message = "";

// Proses update status pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $payment_id = $_POST['payment_id'];
    $payment_status = $_POST['payment_status'];
    
    $payment_detail = $payment->getById($payment_id);
    $result = $payment->update($payment_id, $payment_detail['amount'], $payment_detail['payment_method'], $payment_status);
    
    if ($result) {
        // ✅ PERBAIKAN: Ambil data reservation yang benar dari tabel reservations
        if ($payment_status == 'paid') {
            $reservation_detail = $reservation->getById($payment_detail['reservation_id']);
            if ($reservation_detail) {
                $reservation->update(
                    $payment_detail['reservation_id'], 
                    $reservation_detail['check_in'], 
                    $reservation_detail['check_out'], 
                    $reservation_detail['total_price'], 
                    'confirmed'
                );
            }
        }
        $message = "<div class='alert alert-success'>Status pembayaran berhasil diupdate!</div>";
        // Refresh data
        $payments = $payment->getAll();
    } else {
        $message = "<div class='alert alert-danger'>Gagal update status pembayaran!</div>";
    }
}

// Proses hapus pembayaran
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $result = $payment->delete($delete_id);
    
    if ($result) {
        $message = "<div class='alert alert-success'>Data pembayaran berhasil dihapus!</div>";
        // Refresh data
        $payments = $payment->getAll();
    } else {
        $message = "<div class='alert alert-danger'>Gagal menghapus data pembayaran!</div>";
    }
}
?>

<!-- HTML CODE TETAP SAMA SEPERTI SEBELUMNYA -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pembayaran - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .status-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.8em;
        }
        .table-responsive {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .action-buttons .btn {
            margin: 0 2px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">💳 Kelola Pembayaran</span>
            <a href="admin_dasboard.php" class="btn btn-outline-light btn-sm">
                ← Kembali ke Dashboard
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-4">Manajemen Pembayaran</h2>
        
        <!-- Success Message -->
        <?php if (!empty($message)) echo $message; ?>

        <!-- Tabel Pembayaran -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Daftar Semua Pembayaran</h5>
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Reservation ID</th>
                                <th>Amount</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($payments)): ?>
                                <?php $no = 1; ?>
                                <?php foreach($payments as $pay): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo $pay['customer'] ?? 'N/A'; ?></td>
                                    <td>#<?php echo $pay['reservation_id']; ?></td>
                                    <td>Rp <?php echo number_format($pay['amount'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?php echo ucfirst($pay['payment_method']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge status-badge bg-<?php 
                                            if($pay['payment_status'] == 'paid') echo 'success';
                                            elseif($pay['payment_status'] == 'pending') echo 'warning';
                                            elseif($pay['payment_status'] == 'failed') echo 'danger';
                                            elseif($pay['payment_status'] == 'refunded') echo 'secondary';
                                            else echo 'secondary';
                                        ?>">
                                            <?php echo ucfirst($pay['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($pay['payment_date'] ?? 'now')); ?></td>
                                    <td class="action-buttons">
                                        <!-- Form Update Status -->
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="payment_id" value="<?php echo $pay['id']; ?>">
                                            <select name="payment_status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 120px;">
                                                <option value="pending" <?php echo $pay['payment_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="paid" <?php echo $pay['payment_status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                                <option value="failed" <?php echo $pay['payment_status'] == 'failed' ? 'selected' : ''; ?>>Failed</option>
                                                <option value="refunded" <?php echo $pay['payment_status'] == 'refunded' ? 'selected' : ''; ?>>Refunded</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                        
                                        <!-- Delete Button -->
                                        <button class="btn btn-sm btn-outline-danger" 
                                                onclick="confirmDelete(<?php echo $pay['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="fas fa-credit-card fa-2x mb-3"></i><br>
                                        Belum ada data pembayaran
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Statistik -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>Total Pembayaran</h5>
                        <h3><?php echo count($payments); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5>Paid</h5>
                        <h3>
                            <?php 
                                $paid = array_filter($payments, function($pay) {
                                    return $pay['payment_status'] == 'paid';
                                });
                                echo count($paid);
                            ?>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5>Pending</h5>
                        <h3>
                            <?php 
                                $pending = array_filter($payments, function($pay) {
                                    return $pay['payment_status'] == 'pending';
                                });
                                echo count($pending);
                            ?>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <h5>Failed</h5>
                        <h3>
                            <?php 
                                $failed = array_filter($payments, function($pay) {
                                    return $pay['payment_status'] == 'failed';
                                });
                                echo count($failed);
                            ?>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete(paymentId) {
            if (confirm('Apakah Anda yakin ingin menghapus data pembayaran ini?')) {
                window.location.href = 'manage_payment.php?delete_id=' + paymentId;
            }
        }
    </script>
</body>
</html>
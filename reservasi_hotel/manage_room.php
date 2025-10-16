<?php
require_once "check_admin.php";
require_once "Room.php";

$room = new Room();
$rooms = $room->getAll(); // Ambil semua data kamar
$message = "";

// Kita akan tambahkan logic nanti...
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kamar - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header Sederhana -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">🏨 Kelola Kamar</span>
            <a href="admin_dasboard.php" class="btn btn-outline-light btn-sm">
                ← Kembali ke Dashboard
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="container mt-4">
    <h2>Kelola Kamar Hotel</h2>
    
    <!-- Tombol Tambah Kamar -->
    <div class="mb-3">
        <a href="create_room.php" class="btn btn-success">
            <i class="fas fa-plus me-2"></i>Tambah Kamar Baru
        </a>
    </div>

    <!-- Tabel Daftar Kamar -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Daftar Semua Kamar</h5>
            
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Kamar</th>
                            <th>Tipe</th>
                            <th>Harga</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($rooms)): ?>
                            <?php $no = 1; ?>
                            <?php foreach($rooms as $room): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $room['room_number']; ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        if($room['room_type'] == 'suite') echo 'warning';
                                        elseif($room['room_type'] == 'deluxe') echo 'info';
                                        else echo 'secondary';
                                    ?>">
                                        <?php echo ucfirst($room['room_type']); ?>
                                    </span>
                                </td>
                                <td>Rp <?php echo number_format($room['price_per_night'], 0, ',', '.'); ?></td>
                                <td><?php echo $room['capacity']; ?> Orang</td>
                                <td>
                                    <span class="badge bg-<?php 
                                        if($room['status'] == 'available') echo 'success';
                                        elseif($room['status'] == 'booked') echo 'danger';
                                        else echo 'warning';
                                    ?>">
                                        <?php echo ucfirst($room['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    <i class="fas fa-bed fa-2x mb-2"></i><br>
                                    Belum ada data kamar
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
    </div>
</body>
</html>
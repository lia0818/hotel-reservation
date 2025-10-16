<?php
session_start();

// Cek admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Buat folder uploads jika belum ada
if (!is_dir('uploads')) {
    mkdir('uploads', 0755, true);
}

require_once "Room.php";

$room = new Room();
$message = "";

// PROSES FORM SUBMIT
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $room_number = $_POST['room_number'];
    $room_type = $_POST['room_type'];
    $price_per_night = (float)$_POST['price_per_night']; // ✅ CONVERT KE FLOAT
    $capacity = (int)$_POST['capacity']; // ✅ CONVERT KE INTEGER
    $description = $_POST['description'];
    $status = 'available';
    
    // Handle file upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
    }
    
    // PANGGIL METHOD CREATE
    $result = $room->create($room_number, $room_type, $price_per_night, $capacity, $status, $description, $image);
    
    if ($result) {
        header("Location: manage_room.php?success=1");
        exit;
    } else {
        $message = "Gagal menambahkan kamar! Error: " . $room->getError();
    }
}
?>

<!-- HTML FORM -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kamar - Hotel System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-bed me-2"></i>Tambah Kamar Baru</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-danger"><?php echo $message; ?></div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nomor Kamar *</label>
                                        <input type="text" name="room_number" class="form-control" required 
                                               placeholder="Contoh: 101, 201">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Tipe Kamar *</label>
                                        <select name="room_type" class="form-control" required>
                                            <option value="">Pilih Tipe</option>
                                            <option value="standard">Standard</option>
                                            <option value="deluxe">Deluxe</option>
                                            <option value="suite">Suite</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Harga per Malam *</label>
                                        <input type="number" name="price_per_night" class="form-control" required 
                                               placeholder="350000" min="0" step="0.01"> <!-- ✅ TAMBAH STEP -->
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Kapasitas *</label>
                                        <select name="capacity" class="form-control" required>
                                            <option value="">Pilih Kapasitas</option>
                                            <option value="1">1 Orang</option>
                                            <option value="2">2 Orang</option>
                                            <option value="3">3 Orang</option>
                                            <option value="4">4 Orang</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Gambar Kamar</label>
                                        <input type="file" name="image" class="form-control" accept="image/*">
                                        <small class="text-muted">Optional: Upload foto kamar</small>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi Kamar</label>
                                <textarea name="description" class="form-control" rows="3" 
                                          placeholder="Deskripsi fasilitas kamar..."></textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="manage_rooms.php" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Tambah Kamar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
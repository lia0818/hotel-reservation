<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logout-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        .logout-card h3 {
            margin-bottom: 1rem;
            color: #333;
        }
        .logout-card p {
            margin-bottom: 2rem;
            color: #666;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn {
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: 500;
            min-width: 100px;
        }
    </style>
</head>
<body>
    <div class="logout-card">
        <h3>Konfirmasi Logout</h3>
        <p>Apakah Anda yakin ingin logout dari sistem?</p>
        
        <div class="btn-group">
            <button class="btn btn-secondary" onclick="window.history.back()">Batal</button>
            <a href="do_logout.php" class="btn btn-danger">Ya, Logout</a>
        </div>
    </div>
</body>
</html>
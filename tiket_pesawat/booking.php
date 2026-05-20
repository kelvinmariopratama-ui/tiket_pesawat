<?php
include 'koneksi.php';

// Fix SQL Injection - Gunakan prepared statement
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM flights WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$flight = mysqli_fetch_array(mysqli_stmt_get_result($stmt));

if (!$flight) {
    die("<div style='text-align:center; padding:50px;'>Penerbangan tidak ditemukan. <a href='index.php'>Kembali</a></div>");
}

$success = false;
$error = '';

if(isset($_POST['pesan'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jumlah = (int)$_POST['jumlah'];
    $total = $jumlah * $flight['harga'];
    
    if (empty($nama)) {
        $error = "Nama harus diisi!";
    } elseif ($jumlah < 1) {
        $error = "Jumlah tiket minimal 1!";
    } else {
        $stmt_insert = mysqli_prepare($conn, "INSERT INTO bookings (nama_penumpang, flight_id, jumlah_tiket, total_harga) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt_insert, "siii", $nama, $id, $jumlah, $total);
        
        if (mysqli_stmt_execute($stmt_insert)) {
            $success = true;
        } else {
            $error = "Gagal melakukan booking. Silakan coba lagi.";
        }
        mysqli_stmt_close($stmt_insert);
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Tiket - FlyBook</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: white;
            text-decoration: none;
            margin-bottom: 30px;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateX(-5px);
        }

        .booking-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        @media (max-width: 768px) {
            .booking-wrapper {
                grid-template-columns: 1fr;
            }
        }

        .flight-summary {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            animation: slideInLeft 0.5s ease-out;
        }

        .booking-form {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            animation: slideInRight 0.5s ease-out;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .summary-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px;
            color: white;
        }

        .summary-header h3 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .summary-header p {
            opacity: 0.9;
            font-size: 14px;
        }

        .summary-body {
            padding: 25px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .detail-label {
            color: #666;
            font-weight: 500;
        }

        .detail-value {
            font-weight: 600;
            color: #333;
        }

        .total-row {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #667eea;
            font-size: 18px;
        }

        .total-row .detail-value {
            color: #667eea;
            font-size: 24px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }

        .form-group label i {
            color: #667eea;
            margin-right: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .success-message {
            background: #d4edda;
            border: 2px solid #28a745;
            color: #155724;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .error-message {
            background: #f8d7da;
            border: 2px solid #dc3545;
            color: #721c24;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .success-actions {
            margin-top: 20px;
            display: flex;
            gap: 15px;
        }

        .btn-primary {
            flex: 1;
            text-align: center;
            padding: 12px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary {
            flex: 1;
            text-align: center;
            padding: 12px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover, .btn-secondary:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Flights
        </a>

        <div class="booking-wrapper">
            <div class="flight-summary">
                <div class="summary-header">
                    <h3><i class="fas fa-plane"></i> Flight Details</h3>
                    <p>Review your selected flight</p>
                </div>
                <div class="summary-body">
                    <div class="detail-row">
                        <span class="detail-label">Flight Code</span>
                        <span class="detail-value"><?= htmlspecialchars($flight['kode_penerbangan']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Route</span>
                        <span class="detail-value"><?= htmlspecialchars($flight['asal']); ?> → <?= htmlspecialchars($flight['tujuan']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Date</span>
                        <span class="detail-value"><?= date('l, d F Y', strtotime($flight['tanggal'])); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Time</span>
                        <span class="detail-value"><?= date('H:i', strtotime($flight['tanggal'])); ?> WIB</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Price per Ticket</span>
                        <span class="detail-value">Rp <?= number_format($flight['harga'], 0, ',', '.'); ?></span>
                    </div>
                    <div class="detail-row total-row">
                        <span class="detail-label">Total Price</span>
                        <span class="detail-value" id="totalPriceDisplay">Rp <?= number_format($flight['harga'], 0, ',', '.'); ?></span>
                    </div>
                </div>
            </div>

            <div class="booking-form">
                <?php if ($success): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle" style="font-size: 24px;"></i>
                        <div>
                            <strong>Booking Successful!</strong><br>
                            Your ticket has been booked successfully.
                        </div>
                    </div>
                    <div class="success-actions">
                        <a href="databooking.php" class="btn-primary">
                            <i class="fas fa-ticket-alt"></i> View My Bookings
                        </a>
                        <a href="index.php" class="btn-secondary">
                            <i class="fas fa-search"></i> Book Another
                        </a>
                    </div>
                <?php else: ?>
                    <?php if ($error): ?>
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle" style="font-size: 20px;"></i>
                            <span><?= $error; ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <h3 style="margin-bottom: 25px; color: #333;">
                        <i class="fas fa-edit"></i> Passenger Information
                    </h3>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Full Name</label>
                            <input type="text" name="nama" placeholder="Enter passenger name" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-ticket"></i> Number of Tickets</label>
                            <input type="number" name="jumlah" id="jumlahTiket" min="1" value="1" required>
                        </div>
                        <button type="submit" name="pesan" class="btn-submit">
                            <i class="fas fa-shopping-cart"></i> Confirm Booking
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (!$success): ?>
    <script>
        const hargaPerTiket = <?= $flight['harga']; ?>;
        const jumlahInput = document.getElementById('jumlahTiket');
        const totalDisplay = document.getElementById('totalPriceDisplay');
        
        function updateTotal() {
            let jumlah = parseInt(jumlahInput.value) || 0;
            let total = jumlah * hargaPerTiket;
            totalDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        }
        
        jumlahInput.addEventListener('input', updateTotal);
    </script>
    <?php endif; ?>
</body>
</html>
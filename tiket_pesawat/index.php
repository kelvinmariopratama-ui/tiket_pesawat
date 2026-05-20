<?php
session_start();
// Jika belum login, arahkan ke halaman login
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

include 'koneksi.php'; 
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Tiket Pesawat</title>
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
            background: #f5f7fa;
        }

        /* Navbar */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
        }

        .logo i {
            font-size: 28px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            text-decoration: none;
            color: #555;
            font-weight: 500;
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-links a:hover {
            color: #667eea;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            padding-left: 20px;
            border-left: 2px solid #e1e5e9;
        }

        .user-info span {
            color: #333;
            font-weight: 500;
        }

        .logout-btn {
            background: #fee;
            color: #f44336 !important;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #f44336;
            color: white !important;
        }

        /* Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }

        /* Header */
        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #666;
        }

        /* Flight Cards Grid */
        .flights-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        .flight-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeInUp 0.5s ease-out;
        }

        .flight-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .flight-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .flight-code {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .flight-price {
            font-size: 24px;
            font-weight: 700;
        }

        .flight-price small {
            font-size: 12px;
            font-weight: 400;
            opacity: 0.9;
        }

        .flight-body {
            padding: 20px;
        }

        .route {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .city {
            text-align: center;
        }

        .city .city-name {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .city .city-label {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .flight-line {
            flex: 1;
            margin: 0 15px;
            position: relative;
            text-align: center;
        }

        .flight-line i {
            color: #667eea;
            font-size: 20px;
        }

        .flight-line::before,
        .flight-line::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 30%;
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .flight-line::before {
            left: 0;
        }

        .flight-line::after {
            right: 0;
        }

        .date-info {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }

        .date-info div {
            text-align: center;
            flex: 1;
        }

        .date-info i {
            color: #667eea;
            font-size: 18px;
            margin-bottom: 5px;
            display: block;
        }

        .date-info .label {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
        }

        .date-info .value {
            font-size: 14px;
            font-weight: 500;
            color: #333;
        }

        .btn-book {
            display: block;
            text-align: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-book:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 16px;
        }

        .empty-state i {
            font-size: 80px;
            color: #ddd;
            margin-bottom: 20px;
        }

        .empty-state p {
            color: #999;
            font-size: 16px;
        }

        @media (max-width: 768px) {
            .nav-container {
                padding: 0 15px;
            }
            
            .container {
                padding: 20px;
            }
            
            .flights-grid {
                grid-template-columns: 1fr;
            }
            
            .nav-links span {
                display: none;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <i class="fas fa-plane"></i>
                <span>FlyBook</span>
            </div>
            <div class="nav-links">
                <a href="index.php">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="databooking.php">
                    <i class="fas fa-ticket-alt"></i>
                    <span>My Bookings</span>
                </a>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>Available Flights</h1>
            <p>Book your next adventure with the best prices</p>
        </div>

        <div class="flights-grid">
            <?php
            $data = mysqli_query($conn, "SELECT * FROM flights");
            if (mysqli_num_rows($data) > 0) {
                while($d = mysqli_fetch_array($data)){
            ?>
                <div class="flight-card">
                    <div class="flight-header">
                        <span class="flight-code"><?= htmlspecialchars($d['kode_penerbangan']); ?></span>
                        <span class="flight-price">
                            Rp <?= number_format($d['harga'], 0, ',', '.'); ?>
                            <small>/tiket</small>
                        </span>
                    </div>
                    <div class="flight-body">
                        <div class="route">
                            <div class="city">
                                <div class="city-name"><?= htmlspecialchars($d['asal']); ?></div>
                                <div class="city-label">Departure</div>
                            </div>
                            <div class="flight-line">
                                <i class="fas fa-plane"></i>
                            </div>
                            <div class="city">
                                <div class="city-name"><?= htmlspecialchars($d['tujuan']); ?></div>
                                <div class="city-label">Arrival</div>
                            </div>
                        </div>
                        <div class="date-info">
                            <div>
                                <i class="fas fa-calendar-alt"></i>
                                <div class="label">Date</div>
                                <div class="value"><?= date('d M Y', strtotime($d['tanggal'])); ?></div>
                            </div>
                            <div>
                                <i class="fas fa-clock"></i>
                                <div class="label">Time</div>
                                <div class="value"><?= date('H:i', strtotime($d['tanggal'])); ?></div>
                            </div>
                        </div>
                        <a href="booking.php?id=<?= $d['id']; ?>" class="btn-book">
                            <i class="fas fa-shopping-cart"></i> Book Now
                        </a>
                    </div>
                </div>
            <?php 
                }
            } else { 
            ?>
                <div class="empty-state">
                    <i class="fas fa-plane-slash"></i>
                    <p>No flights available at the moment.</p>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
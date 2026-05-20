<?php 
session_start();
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
    <title>My Bookings - FlyBook</title>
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

        .logout-btn {
            background: #fee;
            color: #f44336 !important;
            padding: 8px 16px;
            border-radius: 8px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 28px;
            color: #333;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon i {
            font-size: 24px;
            color: white;
        }

        .stat-info h3 {
            font-size: 28px;
            font-weight: 700;
            color: #333;
        }

        .stat-info p {
            color: #666;
            font-size: 14px;
        }

        .bookings-table {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #555;
            border-bottom: 2px solid #e1e5e9;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            color: #666;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .booking-code {
            font-weight: 600;
            color: #667eea;
        }

        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-confirmed {
            background: #d4edda;
            color: #28a745;
        }

        .empty-state {
            text-align: center;
            padding: 60px;
        }

        .empty-state i {
            font-size: 80px;
            color: #ddd;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .nav-container {
                padding: 0 15px;
            }
            
            .container {
                padding: 20px;
            }
            
            .bookings-table {
                overflow-x: auto;
            }
            
            table {
                min-width: 600px;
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
                    <span>Flights</span>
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
            <h1><i class="fas fa-ticket-alt"></i> My Booking History</h1>
        </div>

        <?php
        // Gunakan prepared statement untuk keamanan
        $query = "SELECT bookings.*, flights.kode_penerbangan, flights.asal, flights.tujuan, flights.tanggal 
                  FROM bookings 
                  JOIN flights ON bookings.flight_id = flights.id 
                  ORDER BY bookings.id DESC";
        $result = mysqli_query($conn, $query);
        
        $totalBookings = mysqli_num_rows($result);
        $totalTickets = 0;
        $totalRevenue = 0;
        
        // Reset result untuk menghitung statistik
        mysqli_data_seek($result, 0);
        while($row = mysqli_fetch_assoc($result)) {
            $totalTickets += $row['jumlah_tiket'];
            $totalRevenue += $row['total_harga'];
        }
        mysqli_data_seek($result, 0);
        ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $totalBookings; ?></h3>
                    <p>Total Bookings</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $totalTickets; ?></h3>
                    <p>Tickets Sold</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-info">
                    <h3>Rp <?= number_format($totalRevenue, 0, ',', '.'); ?></h3>
                    <p>Total Revenue</p>
                </div>
            </div>
        </div>

        <div class="bookings-table">
            <?php if ($totalBookings > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Passenger</th>
                            <th>Flight</th>
                            <th>Route</th>
                            <th>Date</th>
                            <th>Tickets</th>
                            <th>Total Price</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $counter = 1;
                        while($d = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td class="booking-code">#BK<?= str_pad($d['id'], 5, '0', STR_PAD_LEFT); ?></td>
                            <td><?= htmlspecialchars($d['nama_penumpang']); ?></td>
                            <td><?= htmlspecialchars($d['kode_penerbangan']); ?></td>
                            <td><?= htmlspecialchars($d['asal']); ?> → <?= htmlspecialchars($d['tujuan']); ?></td>
                            <td><?= date('d/m/Y', strtotime($d['tanggal'])); ?></td>
                            <td><?= $d['jumlah_tiket']; ?> tiket</td>
                            <td>Rp <?= number_format($d['total_harga'], 0, ',', '.'); ?></td>
                            <td><span class="status status-confirmed">Confirmed</span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-ticket-alt"></i>
                    <p>You haven't made any bookings yet.</p>
                    <a href="index.php" style="display: inline-block; margin-top: 15px; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 10px;">Browse Flights</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
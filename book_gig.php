<?php
session_start();
include 'db.php';
if (!isset($_SESSION['userid'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$booking_success = false;
$gig_title = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $gig_id = $_POST['gig_id'];
    $buyer_id = $_SESSION['userid'];
    
    // Get gig details for confirmation
    $gig_query = $conn->query("SELECT title FROM gigs WHERE id = '$gig_id'");
    if ($gig_query->num_rows > 0) {
        $gig_data = $gig_query->fetch_assoc();
        $gig_title = $gig_data['title'];
    }
    
    $conn->query("INSERT INTO bookings (gig_id, buyer_id) VALUES ('$gig_id', '$buyer_id')");
    $booking_success = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - FiverrPro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .booking-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 50px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 100%;
            max-width: 500px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .booking-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #38a169, #48bb78);
        }

        .success-icon {
            font-size: 80px;
            color: #38a169;
            margin-bottom: 30px;
            animation: bounce 1s ease;
        }

        .booking-title {
            font-size: 28px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 15px;
        }

        .booking-message {
            color: #718096;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .service-name {
            background: rgba(56, 161, 105, 0.1);
            color: #38a169;
            padding: 15px;
            border-radius: 12px;
            font-weight: 600;
            margin-bottom: 30px;
            border: 2px solid rgba(56, 161, 105, 0.2);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 32px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.9);
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-secondary:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }

        /* Responsive */
        @media (max-width: 480px) {
            .booking-container {
                padding: 30px 25px;
                margin: 10px;
            }
            
            .booking-title {
                font-size: 24px;
            }
            
            .btn {
                display: block;
                margin: 10px 0;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="booking-container">
        <?php if ($booking_success): ?>
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 class="booking-title">Booking Successful!</h1>
            <p class="booking-message">
                Your service has been booked successfully. The seller will contact you soon with further details.
            </p>
            <div class="service-name">
                <i class="fas fa-briefcase"></i>
                <?php echo htmlspecialchars($gig_title); ?>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-primary">
                    <i class="fas fa-home"></i>
                    Back to Dashboard
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-search"></i>
                    Browse More Services
                </a>
            </div>
        <?php else: ?>
            <div class="success-icon" style="color: #e53e3e;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h1 class="booking-title">Booking Error</h1>
            <p class="booking-message">
                There was an error processing your booking. Please try again.
            </p>
            <div>
                <a href="dashboard.php" class="btn btn-primary">
                    <i class="fas fa-home"></i>
                    Back to Dashboard
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

<?php
include 'db.php';
$gigs = $conn->query("SELECT gigs.*, users.username FROM gigs JOIN users ON gigs.seller_id = users.id ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FiverrPro - Premium Freelance Services</title>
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
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }

        .logo {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 50px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 14px;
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

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 80px 0 60px;
            color: white;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .hero p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        /* Gigs Section */
        .gigs-section {
            padding: 60px 0;
        }

        .section-title {
            text-align: center;
            color: white;
            font-size: 36px;
            font-weight: 600;
            margin-bottom: 50px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .gigs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .gig-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .gig-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
        }

        .gig-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .gig-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #2d3748;
        }

        .gig-description {
            color: #718096;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .gig-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .gig-seller {
            color: #667eea;
            font-weight: 500;
        }

        .gig-price {
            font-size: 24px;
            font-weight: 700;
            color: #38a169;
        }

        .gig-delivery {
            color: #718096;
            font-size: 14px;
        }

        .book-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #38a169, #48bb78);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 16px;
        }

        .book-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(56, 161, 105, 0.4);
        }

        /* Footer */
        footer {
            background: rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            padding: 40px 0;
            text-align: center;
            color: white;
            margin-top: 60px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-links {
            display: flex;
            gap: 30px;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
            opacity: 0.8;
            transition: opacity 0.3s ease;
        }

        .footer-links a:hover {
            opacity: 1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 36px;
            }
            
            .gigs-grid {
                grid-template-columns: 1fr;
            }
            
            .header-content {
                flex-direction: column;
                gap: 20px;
            }
            
            .footer-content {
                flex-direction: column;
                text-align: center;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .gig-card {
            animation: fadeInUp 0.6s ease forwards;
        }

        .gig-card:nth-child(1) { animation-delay: 0.1s; }
        .gig-card:nth-child(2) { animation-delay: 0.2s; }
        .gig-card:nth-child(3) { animation-delay: 0.3s; }
        .gig-card:nth-child(4) { animation-delay: 0.4s; }
        .gig-card:nth-child(5) { animation-delay: 0.5s; }
        .gig-card:nth-child(6) { animation-delay: 0.6s; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-crown"></i> FiverrPro
                </div>
                <div class="nav-buttons">
                    <a href="signup.php" class="btn btn-secondary">Sign Up</a>
                    <a href="login.php" class="btn btn-primary">Login</a>
                </div>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h1>Premium Freelance Services</h1>
            <p>Discover top-tier talent and exceptional services from verified professionals</p>
        </div>
    </section>

    <section class="gigs-section">
        <div class="container">
            <h2 class="section-title">Featured Services</h2>
            <div class="gigs-grid">
                <?php while ($row = $gigs->fetch_assoc()): ?>
                    <div class="gig-card">
                        <?php if (!empty($row['gig_image']) && file_exists('uploads/' . $row['gig_image'])): ?>
                            <img src="uploads/<?php echo $row['gig_image']; ?>" alt="<?php echo $row['title']; ?>" class="gig-image">
                        <?php else: ?>
                            <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Professional Service" class="gig-image">
                        <?php endif; ?>
                        
                        <h3 class="gig-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p class="gig-description"><?php echo htmlspecialchars(substr($row['description'], 0, 100)) . (strlen($row['description']) > 100 ? '...' : ''); ?></p>
                        
                        <div class="gig-meta">
                            <span class="gig-seller">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($row['username']); ?>
                            </span>
                            <span class="gig-price">$<?php echo number_format($row['price'], 2); ?></span>
                        </div>
                        
                        <div class="gig-delivery">
                            <i class="fas fa-clock"></i> Delivery in <?php echo $row['delivery_time']; ?> days
                        </div>
                        
                        <form method="post" action="book_gig.php" style="margin-top: 20px;">
                            <input type="hidden" name="gig_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="book-btn">
                                <i class="fas fa-shopping-cart"></i> Book Now
                            </button>
                        </form>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div>
                    <h3><i class="fas fa-crown"></i> FiverrPro</h3>
                    <p>Premium freelance services platform</p>
                </div>
                <div class="footer-links">
                    <a href="#"><i class="fas fa-home"></i> Home</a>
                    <a href="#"><i class="fas fa-info-circle"></i> About</a>
                    <a href="#"><i class="fas fa-envelope"></i> Contact</a>
                    <a href="#"><i class="fas fa-shield-alt"></i> Privacy</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>

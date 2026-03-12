<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Dashboard - Voyega.lk</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-container {
            max-width: 800px;
            margin: 50px auto;
            text-align: center;
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            position: relative;
            z-index: 2;
        }
        
        .welcome-header {
            font-size: 36px;
            color: #333;
            margin-bottom: 20px;
        }
        
        .user-name {
            color: #076be6;
            font-weight: bold;
        }
        
        .dashboard-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }
        
        .dashboard-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        
        .dashboard-card h3 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .dashboard-card p {
            color: #666;
            margin-bottom: 15px;
        }
        
        .logout-btn {
            background: linear-gradient(45deg, #ff4444, #ff6b6b);
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255,68,68,0.3);
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 20px;
                margin: 20px auto;
            }
            
            .welcome-header {
                font-size: 28px;
            }
            
            .dashboard-menu {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="hero">
        <nav>
            <img src="IMG_5904.PNG" alt="Voyega Logo" class="logo">
            <ul>
                <li><a href="index.html" class="nav-link">Home</a></li>
                <li><a href="trending.html" class="nav-link">Trending</a></li>
                <li><a href="collections.html" class="nav-link">Collections</a></li>
                <li><a href="privacy.html" class="nav-link">Privacy</a></li>
                <li><a href="contact.html" class="nav-link">Contact</a></li>
            </ul>
            <div class="nav-button">
                <a href="login.html" class="login-btn">Log in</a>
                <a href="https://www.facebook.com/Voyega" target="_blank" class="join-btn">Join</a>
            </div>
        </nav>

        <div class="dashboard-container">
            <h1 class="welcome-header">Welcome, <span class="user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></span>!</h1>
            <p>You are now logged in to your account.</p>
            
            <div class="dashboard-menu">
                <div class="dashboard-card">
                    <h3>My Profile</h3>
                    <p>View and edit your profile information</p>
                    <a href="#" class="dashboard-btn">Go to Profile</a>
                </div>
                
                <div class="dashboard-card">
                    <h3>My Orders</h3>
                    <p>Track your orders and history</p>
                    <a href="#" class="dashboard-btn">View Orders</a>
                </div>
                
                <div class="dashboard-card">
                    <h3>Wishlist</h3>
                    <p>Items you've saved for later</p>
                    <a href="#" class="dashboard-btn">View Wishlist</a>
                </div>
                
                <div class="dashboard-card">
                    <h3>Settings</h3>
                    <p>Manage your account settings</p>
                    <a href="#" class="dashboard-btn">Go to Settings</a>
                </div>
            </div>
            
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
        
        <img src="pic.png" alt="Shopping Feature" class="feature-img anim">
    </div>
</body>
</html>
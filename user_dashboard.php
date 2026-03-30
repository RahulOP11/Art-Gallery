<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> RP Artspace - Gallery Management</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #ec4899;
            --accent-color: #f59e0b;
            --success-color: #10b981;
            --info-color: #06b6d4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--primary-color) !important;
        }

        .nav-link {
            font-weight: 500;
            color: #64748b !important;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        /* Welcome Banner with Art Patterns */
        .welcome-banner {
            background: linear-gradient(100deg,rgb(208, 0, 255) 0%,rgb(119, 0, 239) 100%);
            min-height: 400px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .art-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.3;
            background-image: 
                radial-gradient(circle at 20% 20%, rgba(255,255,255,0.3) 2px, transparent 2px),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.2) 1px, transparent 1px),
                radial-gradient(circle at 40% 40%, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px, 30px 30px, 70px 70px;
            animation: float 6s ease-in-out infinite;
        }

        .art-pattern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }

        .welcome-content {
            text-align: center;
            z-index: 2;
            position: relative;
        }

        .welcome-content h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .welcome-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        /* Art Type Carousels */
        .art-section {
            margin: 4rem 0;
        }

        .art-section h2 {
            text-align: center;
            margin-bottom: 2rem;
            color: #1f2937;
            font-weight: 600;
        }

        .carousel-container {
            position: relative;
            overflow: hidden;
            padding: 1rem 0;
        }

        .carousel-track {
            display: flex;
            animation: scroll 25s linear infinite;
            gap: 1.5rem;
        }

        .carousel-track:hover {
            animation-play-state: paused;
        }

        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(calc(-100%)); }
            100% { transform: translateX(-100%); }
        }

        .art-card {
            min-width: 280px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .art-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .art-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            position: relative;
            overflow: hidden;
        }

        .art-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.2) 50%, transparent 70%);
        }

        .art-info {
            padding: 1rem;
            text-align: center;
        }

        .art-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #1f2937;
        }

        .art-artist {
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .art-price {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.1rem;
        }

        /* Watercolor specific styling */
        .watercolor .art-image {
            background: linear-gradient(135deg, #a8e6cf 0%, #dcedc8 100%);
        }

        /* Acrylic specific styling */
        .acrylic .art-image {
            background: linear-gradient(135deg, #ff8a80 0%, #ffab91 100%);
        }

        /* Oil painting specific styling */
        .oil .art-image {
            background: linear-gradient(135deg, #8e24aa 0%, #ab47bc 100%);
        }

        /* Sculpture specific styling */
        .sculpture .art-image {
            background: linear-gradient(135deg, #5d4037 0%, #8d6e63 100%);
        }

        /* Mixed art specific styling */
        .mixed .art-image {
            background: linear-gradient(135deg,rgb(69, 4, 198) 0%, #ff9800 100%);
        }

        /* Artist Tabs */
        .artist-tabs {
            margin: 4rem 0;
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .artist-tabs h2 {
            text-align: center;
            margin-bottom: 2rem;
            color: #1f2937;
        }

        .nav-tabs {
            border: none;
            justify-content: center;
        }

        .nav-tabs .nav-link {
            border: none;
            border-radius: 25px;
            padding: 0.75rem 1.5rem;
            margin: 0 0.5rem;
            background: #f1f5f9;
            color: #64748b;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link.active {
            background: var(--primary-color);
            color: white;
        }

        .artist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .artist-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .artist-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .artist-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .artist-name {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #1f2937;
        }

        .artist-medium {
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .artist-stats {
            display: flex;
            justify-content: space-around;
            margin-top: 1rem;
        }

        .stat {
            text-align: center;
        }

        .stat-number {
            font-weight: 600;
            color: var(--primary-color);
        }

        .stat-label {
            font-size: 0.8rem;
            color: #6b7280;
        }

        /* Custom Order Section */
        .custom-order {
            margin: 4rem 0;
            background: linear-gradient(135deg,rgb(32, 69, 237) 0%,rgb(158, 87, 228) 100%);
            border-radius: 20px;
            padding: 3rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .custom-order::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="white" opacity="0.1"/><circle cx="80" cy="80" r="2" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="1" fill="white" opacity="0.1"/></svg>');
            opacity: 0.3;
        }

        .custom-order-content {
            position: relative;
            z-index: 2;
        }

        .custom-order h2 {
            text-align: center;
            margin-bottom: 2rem;
            font-weight: 600;
        }

        .order-form {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 2rem;
            margin-top: 2rem;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 10px;
            padding: 0.75rem;
            margin-bottom: 1rem;
        }

        .btn-custom {
            background: linear-gradient(135deg,rgb(123, 0, 255),rgb(17, 0, 255));
            border: none;
            border-radius: 25px;
            padding: 0.75rem 2rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .welcome-content h1 {
                font-size: 2rem;
            }
            
            .art-card {
                min-width: 240px;
            }
            
            .custom-order {
                padding: 2rem 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-palette me-2"></i>Artscape
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#artists">Artists</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="buy_artworks.php">Buy Artworks</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#custom">Custom Order</a>
                    </li>
                </ul>
                <div class="navbar-nav">
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>Welcome, Role-User
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="index.html"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

  

    <!-- Welcome Banner -->
    <section class="welcome-banner" id="home" style="margin-top: 76px; min-height: 260px;">
        <div class="art-pattern"></div>
        <div class="welcome-content">
            <h1>Welcome to  RP Artscape</h1>
            <p>Discover Beautiful Artworks from Talented Artists</p>
            <button class="btn btn-custom">
                <i class="fas fa-brush me-2"></i>Explore Gallery
            </button>
        </div>
    </section>

    <div class="container">
        <!-- Watercolor Section -->
        <section class="art-section" id="gallery">
            <h2><i class="fas fa-tint me-2"></i>Watercolor Paintings</h2>
            <div class="carousel-container">
                <div class="carousel-track">
                    <div class="art-card watercolor">
                       <div class="art-image">
                      <img src="images/water/w1.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                    </div>
                        <div class="art-info">
                            <div class="art-title">Serene Landscape</div>
                            <div class="art-artist">by Emily Watson</div>
                            <div class="art-price">₹3,500</div>
                        </div>
                    </div>
                    <div class="art-card watercolor">
                        <div class="art-image">
                            <img src="images/water/w2.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Spring Blooms</div>
                            <div class="art-artist">by Sarah Chen</div>
                            <div class="art-price">₹4,200</div>
                        </div>
                    </div>
                    <div class="art-card watercolor">
                        <div class="art-image">
                            <img src="images/water/w3.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Indian Dreams</div>
                            <div class="art-artist">by Maria Rodriguez</div>
                            <div class="art-price">₹2,800</div>
                        </div>
                    </div>
                    <div class="art-card watercolor">
                        <div class="art-image">
                            <img src="images/water/w4.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Cloudy Skies</div>
                            <div class="art-artist">by James Park</div>
                            <div class="art-price">₹3,900</div>
                        </div>
                    </div>
                    <div class="art-card watercolor">
                        <div class="art-image">
                           <img src="images/water/w5.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Garden Paradise</div>
                            <div class="art-artist">by Lisa Kim</div>
                            <div class="art-price">₹4,500</div>
                        </div>
                    </div>
                    <div class="art-card watercolor">
                        <div class="art-image">
                            <img src="images/water/w6.jpg" alt="Sunset Reflections" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Moonlight Reflections</div>
                            <div class="art-artist">by Priya Sharma</div>
                            <div class="art-price">₹3,200</div>
                        </div>
                    </div>
                    <div class="art-card watercolor">
                        <div class="art-image">
                            <img src="images/water/w7.jpg" alt="Blue Horizon" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Blue Horizon</div>
                            <div class="art-artist">by Daniel Lee</div>
                            <div class="art-price">₹4,800</div>
                        </div>
                    </div>
                    <div class="art-card watercolor">
                        <div class="art-image">
                            <img src="images/water/w8.jpg" alt="Autumn Leaves" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Autumn Zebtrip</div>
                            <div class="art-artist">by Sofia Rossi</div>
                            <div class="art-price">₹3,700</div>
                        </div>
                    </div>
                    <div class="art-card watercolor">
                        <div class="art-image">
                            <img src="images/water/w9.jpg" alt="Morning Mist" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Morning Mist</div>
                            <div class="art-artist">by Ahmed Nasser</div>
                            <div class="art-price">₹5,100</div>
                        </div>
                    </div>
                    <!-- Duplicate starting two cards for seamless carousel loop -->
                    <div class="art-card watercolor">
                        <div class="art-image">
                            <img src="images/water/w1.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Serene Landscape</div>
                            <div class="art-artist">by Emily Watson</div>
                            <div class="art-price">₹3,500</div>
                        </div>
                    </div>
                    <div class="art-card watercolor">
                        <div class="art-image">
                            <img src="images/water/w2.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Spring Blooms</div>
                            <div class="art-artist">by Sarah Chen</div>
                            <div class="art-price">₹4,200</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Acrylic Section -->
        <section class="art-section">
            <h2><i class="fas fa-paint-brush me-2"></i>Acrylic Paintings</h2>
            <div class="carousel-container">
                <div class="carousel-track">
                    <div class="art-card acrylic">
                        <div class="art-image">
                             <img src="images/acrylic/a1.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Urban Symphony</div>
                            <div class="art-artist">by David Chen</div>
                            <div class="art-price">₹5,000</div>
                        </div>
                    </div>
                    <div class="art-card acrylic">
                        <div class="art-image">
                             <img src="images/acrylic/a2.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Shree Passion</div>
                            <div class="art-artist">by Alex Turner</div>
                            <div class="art-price">₹4,700</div>
                        </div>
                    </div>
                    <div class="art-card acrylic">
                        <div class="art-image">
                             <img src="images/acrylic/a1.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Love Abstract</div>
                            <div class="art-artist">by Luna Martinez</div>
                            <div class="art-price">₹6,200</div>
                        </div>
                    </div>
                    <div class="art-card acrylic">
                        <div class="art-image">
                             <img src="images/acrylic/a3.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Stellar Win</div>
                            <div class="art-artist">by Rio Kim</div>
                            <div class="art-price">₹5,800</div>
                        </div>
                    </div>
                    <div class="art-card acrylic">
                        <div class="art-image">
                          <img src="images/acrylic/a4.jpg" alt="Golden Hour" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Golden Hour</div>
                            <div class="art-artist">by Maya Patel</div>
                            <div class="art-price">₹5,400</div>
                        </div>
                    </div>
                    <div class="art-card acrylic">
                        <div class="art-image">
                          <img src="images/acrylic/a5.jpg" alt="Vivid Dreams" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Vivid Dreams</div>
                            <div class="art-artist">by Priya Sharma</div>
                            <div class="art-price">₹6,700</div>
                        </div>
                    </div>
                    <div class="art-card acrylic">
                        <div class="art-image">
                          <img src="images/acrylic/a6.jpg" alt="Color Burst" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Color Burst</div>
                            <div class="art-artist">by Daniel Lee</div>
                            <div class="art-price">₹5,900</div>
                        </div>
                    </div>
                    <div class="art-card acrylic">
                        <div class="art-image">
                          <img src="images/acrylic/a7.jpg" alt="Mystic Forest" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Mystic Forest</div>
                            <div class="art-artist">by Sofia Rossi</div>
                            <div class="art-price">₹6,100</div>
                        </div>
                    </div>
                    <div class="art-card acrylic">
                        <div class="art-image">
                          <img src="images/acrylic/a8.jpg" alt="Sunrise Melody" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Sunrise Melody</div>
                            <div class="art-artist">by Ahmed Nasser</div>
                            <div class="art-price">₹6,500</div>
                        </div>
                    </div>
                    <div class="art-card acrylic">
                        <div class="art-image">
                          <img src="images/acrylic/a9.jpg" alt="Evening Glow" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Evening Glow</div>
                            <div class="art-artist">by Lisa Kim</div>
                            <div class="art-price">₹6,200 </div>
                        </div>
                    </div>
                    <!-- Duplicate for seamless loop -->
                    <div class="art-card acrylic">
                        <div class="art-image">
                             <img src="images/acrylic/a1.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Urban Symphony</div>
                            <div class="art-artist">by David Chen</div>
                            <div class="art-price">₹5,000</div>
                        </div>
                    </div>
                    <div class="art-card acrylic">
                        <div class="art-image">
                             <img src="images/acrylic/a4.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Shree Passion</div>
                            <div class="art-artist">by Alex Turner</div>
                            <div class="art-price">₹5,800</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Oil Paintings Section -->
        <section class="art-section">
            <h2><i class="fas fa-palette me-2"></i>Oil Paintings</h2>
            <div class="carousel-container">
                <div class="carousel-track">
                    <div class="art-card oil">
                        <div class="art-image">
                             <img src="images/oil/o1.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Renaissance Portrait</div>
                            <div class="art-artist">by Leonardo Silva</div>
                            <div class="art-price">₹7,800</div>
                        </div>
                    </div>
                    <div class="art-card oil">
                        <div class="art-image">
                            <img src="images/oil/o2.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Ancient Oak</div>
                            <div class="art-artist">by Vincent Moore</div>
                            <div class="art-price">₹8,500</div>
                        </div>
                    </div>
                    <div class="art-card oil">
                        <div class="art-image">
                            <img src="images/oil/o3.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Wild Stallion</div>
                            <div class="art-artist">by Isabella Garcia</div>
                            <div class="art-price">₹6,900</div>
                        </div>
                    </div>
                    <div class="art-card oil">
                        <div class="art-image">
                            <img src="images/oil/o4.jpg" alt="Serene Landscape" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Mismering Mints</div>
                            <div class="art-artist">by Thomas Brown</div>
                            <div class="art-price">₹7,200</div>
                        </div>
                    </div>
                    <div class="art-card oil">
                        <div class="art-image">
                            <img src="images/oil/o5.jpg" alt="Still Life" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Still Life</div>
                            <div class="art-artist">by Sophie White</div>
                            <div class="art-price">₹8,100</div>
                        </div>
                    </div>
                    <div class="art-card oil">
                        <div class="art-image">
                            <img src="images/oil/o6.jpg" alt="Sunlit Fields" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Sunlit Fields</div>
                            <div class="art-artist">by Olivia Brown</div>
                            <div class="art-price">₹7,500</div>
                        </div>
                    </div>
                    <div class="art-card oil">
                        <div class="art-image">
                            <img src="images/oil/o7.jpg" alt="Harbor View" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Harbor View</div>
                            <div class="art-artist">by Ethan Clark</div>
                            <div class="art-price">₹8,300</div>
                        </div>
                    </div>
                    <div class="art-card oil">
                        <div class="art-image">
                            <img src="images/oil/o8.jpg" alt="Evening Glow" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Evening Glow</div>
                            <div class="art-artist">by Mia Lopez</div>
                            <div class="art-price">₹7,900</div>
                        </div>
                    </div>
                    <div class="art-card oil">
                        <div class="art-image">
                            <img src="images/oil/o9.jpg" alt="Forest Path" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Forest Path</div>
                            <div class="art-artist">by Noah Kim</div>
                            <div class="art-price">$₹8,700</div>
                        </div>
                    </div>
                    <!-- Duplicate for seamless loop -->
                    <div class="art-card oil">
                        <div class="art-image">
                            <img src="images/oil/o7.jpg" alt="Harbor View" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Renaissance Portrait</div>
                            <div class="art-artist">by Leonardo Silva</div>
                            <div class="art-price">₹8,300</div>
                        </div>
                    </div>
                    <div class="art-card oil">
                        <div class="art-image">
                            <img src="images/oil/o1.jpg" alt="Harbor View" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Ancient Oak</div>
                            <div class="art-artist">by Vincent Moore</div>
                            <div class="art-price">₹7,800</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sculptures Section -->
        <section class="art-section">
            <h2><i class="fas fa-cube me-2"></i>Sculptures</h2>
            <div class="carousel-container">
                <div class="carousel-track">
                    <div class="art-card sculpture">
                        <div class="art-image">
                         <img src="images/sculpture/s1.jpg" alt="Harbor View" style="width:100%;height:100%;object-fit:cover;">   
                        </div>
                        <div class="art-info">
                            <div class="art-title">Human Form</div>
                            <div class="art-artist">by Marcus Stone</div>
                            <div class="art-price">₹12,000</div>
                        </div>
                    </div>
                    <div class="art-card sculpture">
                        <div class="art-image">
                            <img src="images/sculpture/s2.jpg" alt="Harbor View" style="width:100%;height:100%;object-fit:cover;">   
                        </div>
                        <div class="art-info">
                            <div class="art-title">Freedom Bird</div>
                            <div class="art-artist">by Elena Vasquez</div>
                            <div class="art-price">₹15,500</div>
                        </div>
                    </div>
                    <div class="art-card sculpture">
                        <div class="art-image">
                            <img src="images/sculpture/s3.jpg" alt="Harbor View" style="width:100%;height:100%;object-fit:cover;">   
                        </div>
                        <div class="art-info">
                            <div class="art-title">Endless Loop</div>
                            <div class="art-artist">by Roberto Fernandez</div>
                            <div class="art-price">₹9,800</div>
                        </div>
                    </div>
                    <div class="art-card sculpture">
                        <div class="art-image">
                           <img src="images/sculpture/s4.jpg" alt="Harbor View" style="width:100%;height:100%;object-fit:cover;">   
                        </div>
                        <div class="art-info">
                            <div class="art-title">Unity</div>
                            <div class="art-artist">by Amara Johnson</div>
                            <div class="art-price">11,400</div>
                        </div>
                    </div>
                    <div class="art-card sculpture">
                        <div class="art-image">
                            <img src="images/sculpture/s5.jpg" alt="Mountain Peak" style="width:100%;height:100%;object-fit:cover;">   
                        </div>
                        <div class="art-info">
                            <div class="art-title">Mountain Peak</div>
                            <div class="art-artist">by Chen Wei</div>
                            <div class="art-price">₹13,200</div>
                        </div>
                    </div>
                    <div class="art-card sculpture">
                        <div class="art-image">
                            <img src="images/sculpture/s6.jpg" alt="Abstract Flow" style="width:100%;height:100%;object-fit:cover;">   
                        </div>
                        <div class="art-info">
                            <div class="art-title">Abstract Flow</div>
                            <div class="art-artist">by Priya Sharma</div>
                            <div class="art-price">₹10,700</div>
                        </div>
                    </div>
                    <div class="art-card sculpture">
                        <div class="art-image">
                            <img src="images/sculpture/s7.jpg" alt="Stone Harmony" style="width:100%;height:100%;object-fit:cover;">   
                        </div>
                        <div class="art-info">
                            <div class="art-title">Stone Harmony</div>
                            <div class="art-artist">by Daniel Lee</div>
                            <div class="art-price">₹14,600</div>
                        </div>
                    </div>
                    <div class="art-card sculpture">
                        <div class="art-image">
                            <img src="images/sculpture/s8.jpg" alt="Wings of Hope" style="width:100%;height:100%;object-fit:cover;">   
                        </div>
                        <div class="art-info">
                            <div class="art-title">Wings of Hope</div>
                            <div class="art-artist">by Sofia Rossi</div>
                            <div class="art-price">₹9,500</div>
                        </div>
                    </div>
                    <div class="art-card sculpture">
                        <div class="art-image">
                            <img src="images/sculpture/s9.jpg" alt="Celestial Rise" style="width:100%;height:100%;object-fit:cover;">   
                        </div>
                        <div class="art-info">
                            <div class="art-title">Celestial Rise</div>
                            <div class="art-artist">by Ahmed Nasser</div>
                            <div class="art-price">₹16,000</div>
                        </div>
                    </div>
                    <!-- Duplicate for seamless loop -->
                    <div class="art-card sculpture">
                        <div class="art-image">
                            <img src="images/sculpture/s5.jpg" alt="Harbor View" style="width:100%;height:100%;object-fit:cover;">   
                        </div>
                        <div class="art-info">
                            <div class="art-title">Human Form</div>
                            <div class="art-artist">by Marcus Stone</div>
                            <div class="art-price">₹13,200</div>
                        </div>
                    </div>
                    <div class="art-card sculpture">
                        <div class="art-image">
                            <img src="images/sculpture/s1.jpg" alt="Harbor View" style="width:100%;height:100%;object-fit:cover;">   
                        </div>
                        <div class="art-info">
                            <div class="art-title">Freedom Bird</div>
                            <div class="art-artist">by Elena Vasquez</div>
                            <div class="art-price">₹12,000</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Mixed Art Section -->
        
        <section class="art-section">
            <h2><i class="fas fa-cube me-2"></i>Mixed Art</h2>
            <div class="carousel-container">
                <div class="carousel-track">
                    <div class="art-card mixed">
                        <div class="art-image">
                            <img src="images/mix/m1.jpg" alt="Human Form" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Human Form</div>
                            <div class="art-artist">by Marcus Stone</div>
                            <div class="art-price">₹5,900</div>
                        </div>
                    </div>
                    <div class="art-card mixed">
                        <div class="art-image">
                            <img src="images/mix/m2.jpg" alt="Freedom Bird" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Freedom Part</div>
                            <div class="art-artist">by Elena Vasquez</div>
                            <div class="art-price">₹6,300</div>
                        </div>
                    </div>
                    <div class="art-card mixed">
                        <div class="art-image">
                            <img src="images/mix/m3.jpg" alt="Endless Loop" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Endless Loop</div>
                            <div class="art-artist">by Roberto Fernandez</div>
                            <div class="art-price">₹4,700</div>
                        </div>
                    </div>
                    <div class="art-card mixed">
                        <div class="art-image">
                            <img src="images/mix/m4.jpg" alt="Unity" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Max Unity</div>
                            <div class="art-artist">by Amara Johnson</div>
                            <div class="art-price">₹5,400</div>
                        </div>
                    </div>
                    <div class="art-card mixed">
                        <div class="art-image">
                            <img src="images/mix/m5.jpg" alt="Mountain Peak" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Mountain Pie</div>
                            <div class="art-artist">by Chen Wei</div>
                            <div class="art-price">₹6,800</div>
                        </div>
                    </div>
                    <div class="art-card mixed">
                        <div class="art-image">
                            <img src="images/mix/m6.jpg" alt="Abstract Flow" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Abstract Stroke</div>
                            <div class="art-artist">by Priya Sharma</div>
                            <div class="art-price">₹5,600</div>
                        </div>
                    </div>
                    <div class="art-card mixed">
                        <div class="art-image">
                            <img src="images/mix/m7.jpg" alt="Stone Harmony" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Stone Harmony</div>
                            <div class="art-artist">by Daniel Lee</div>
                            <div class="art-price">₹6,100</div>
                        </div>
                    </div>
                    <div class="art-card mixed">
                        <div class="art-image">
                            <img src="images/mix/m8.jpg" alt="Wings of Hope" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Wings of Hope</div>
                            <div class="art-artist">by Sofia Rossi</div>
                            <div class="art-price">₹5,200</div>
                        </div>
                    </div>
                    <div class="art-card mixed">
                        <div class="art-image">
                            <img src="images/mix/m9.jpg" alt="Celestial Rise" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Celestial Rise</div>
                            <div class="art-artist">by Ahmed Nasser</div>
                            <div class="art-price">₹6,500</div>
                        </div>
                    </div>
                    <!-- Duplicate for seamless loop -->
                    <div class="art-card mixed">
                        <div class="art-image">
                            <img src="images/mix/m1.jpg" alt="Human Form" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Human Form</div>
                            <div class="art-artist">by Marcus Stone</div>
                            <div class="art-price">$2,500</div>
                        </div>
                    </div>
                    <div class="art-card mixed">
                        <div class="art-image">
                            <img src="images/mix/m6.jpg" alt="Abstract Flow" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="art-info">
                            <div class="art-title">Abstract Stroke</div>
                            <div class="art-artist">by Priya Sharma</div>
                            <div class="art-price">$2,350</div>
                        </div>
                    </div>
                </div>
            </div>
        </section> 
        <!-- View or Buy Artworks Box -->
        <div class="d-flex justify-content-center my-5">
            <a href="buy_artworks.php" id="buyy" style="text-decoration:none;">
            <div class="shadow-lg rounded-4 p-4 px-5 text-center" style="background: linear-gradient(90deg,#6366f1 0%,#ec4899 100%); color: #fff; font-size:1.4rem; font-weight:600; transition: transform 0.2s;">
                <i class="fas fa-shopping-cart me-2"></i>View or Buy Artworks
            </div>
            </a>
        </div>

    
<!-- Latest by Admins Section -->
<section class="art-section">
    <h2><i class="fas fa-upload me-2"></i>Latest by Admins</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php
        $conn = new mysqli("localhost", "root", "", "artg");
        $sql = "SELECT artwork.title, artist.name AS artist_name, artwork.image, artwork.created_at
                FROM artwork
                JOIN artist ON artwork.artist_id = artist.id
                ORDER BY artwork.created_at DESC
                LIMIT 9";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0):
            while($row = $result->fetch_assoc()):
        ?>
        <div class="col">
            <div class="card h-100 shadow-sm border-0 artist-glow">
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['title']); ?>" style="object-fit:cover;height:220px;">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1"><?php echo htmlspecialchars($row['title']); ?></h5>
                    <p class="card-text text-muted mb-2"><?php echo htmlspecialchars($row['artist_name']); ?></p>
                    <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($row['created_at']); ?></span>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
        <div class="col">
            <div class="alert alert-info text-center w-100">No artworks uploaded by admin yet.</div>
        </div>
        <?php endif; ?>
    </div>
</section>
<style>
    /* Make featured artist cards smaller and 4 per row */
    @media (min-width: 992px) {
        #artists .row.row-cols-1.row-cols-md-3 {
            --bs-gutter-x: 1.5rem;
            --bs-gutter-y: 2rem;
            display: flex;
            flex-wrap: wrap;
        }
        #artists .col {
            flex: 0 0 25%;
            max-width: 25%;
        }
    }
    #artists .card {
        min-width: 0;
        max-width: 100%;
        height: 260px;
    }
    #artists .card-img-top {
        height: 110px !important;
        object-fit: cover;
        border-radius: 12px 12px 0 0;
    }
    #artists .card-body {
        padding: 0.75rem 0.5rem;
    }
    #artists .card-title {
        font-size: 1.05rem;
        margin-bottom: 0.25rem;
    }
    #artists .card-text {
        font-size: 0.92rem;
        margin-bottom: 0.25rem;
    }
    #artists .badge {
        font-size: 0.85em;
        margin-bottom: 0.25rem;
    }
</style>
<script>
    // Change to 4 cards per row for Featured Artists
    document.addEventListener('DOMContentLoaded', function() {
        var artistSection = document.getElementById('artists');
        if (artistSection) {
            var row = artistSection.querySelector('.row');
            if (row) {
                row.classList.remove('row-cols-md-3');
                row.classList.add('row-cols-md-4');
            }
        }
    });
</script>
        <!-- Featured Artists Section -->
        <section class="art-section" id="artists">
            <h2><i class="fas fa-users me-2"></i>Featured Artists</h2>
            <div class="row row-cols-1 row-cols-md-3 g-4">
            <!-- Artist Card 1 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 artist-glow">
                <img src="images/artist/ar1.jpg" class="card-img-top" alt="Emily Watson" style="object-fit:cover;height:220px;">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">Emily Watson</h5>
                    <p class="card-text text-muted mb-2">Watercolor Specialist</p>
                    <span class="badge bg-primary mb-2">15 Works</span>
                    <div>
                    <i class="fas fa-star text-warning"></i> 4.8
                    </div>
                </div>
                </div>
            </div>
            <!-- Artist Card 2 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 artist-glow">
                <img src="images/artist/ar2.jpg" class="card-img-top" alt="Alex Rivera" style="object-fit:cover;height:220px;">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">Alex Rivera</h5>
                    <p class="card-text text-muted mb-2">Mixed Media Artist</p>
                    <span class="badge bg-success mb-2">12 Works</span>
                    <div>
                    <i class="fas fa-star text-warning"></i> 4.6
                    </div>
                </div>
                </div>
            </div>
            <!-- Artist Card 3 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 artist-glow">
                <img src="images/artist/ar3.jpg" class="card-img-top" alt="Sarah Chen" style="object-fit:cover;height:220px;">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">Sarah Chen</h5>
                    <p class="card-text text-muted mb-2">Nature Watercolors</p>
                    <span class="badge bg-info mb-2">18 Works</span>
                    <div>
                    <i class="fas fa-star text-warning"></i> 4.9
                    </div>
                </div>
                </div>
            </div>
            <!-- Artist Card 4 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 artist-glow">
                <img src="images/artist/ar4.jpg" class="card-img-top" alt="Leonardo Silva" style="object-fit:cover;height:220px;">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">Shadana R </h5>
                    <p class="card-text text-muted mb-2">Oil Paintings</p>
                    <span class="badge bg-primary mb-2">45 Works</span>
                    <div>
                    <i class="fas fa-star text-warning"></i> 4.9
                    </div>
                </div>
                </div>
            </div>
            <!-- Artist Card 5 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 artist-glow">
                <img src="images/artist/ar5.jpg" class="card-img-top" alt="Marcus Stone" style="object-fit:cover;height:220px;">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">Arpita Singh</h5>
                    <p class="card-text text-muted mb-2">Sculptor</p>
                    <span class="badge bg-success mb-2">28 Works</span>
                    <div>
                    <i class="fas fa-star text-warning"></i> 4.8
                    </div>
                </div>
                </div>
            </div>
            <!-- Artist Card 6 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 artist-glow">
                <img src="images/artist/ar6.jpg" class="card-img-top" alt="Isabella Garcia" style="object-fit:cover;height:220px;">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">Isabella Garcia</h5>
                    <p class="card-text text-muted mb-2">Equine Art</p>
                    <span class="badge bg-info mb-2">35 Works</span>
                    <div>
                    <i class="fas fa-star text-warning"></i> 4.7
                    </div>
                </div>
                </div>
            </div>
            <!-- Artist Card 7 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 artist-glow">
                <img src="images/artist/ar7.jpg" class="card-img-top" alt="Vincent Moore" style="object-fit:cover;height:220px;">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">Vincent Moore</h5>
                    <p class="card-text text-muted mb-2">Landscape Master</p>
                    <span class="badge bg-primary mb-2">120 Works</span>
                    <div>
                    <i class="fas fa-star text-warning"></i> 5.0
                    </div>
                </div>
                </div>
            </div>
            <!-- Artist Card 8 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 artist-glow">
                <img src="images/artist/ar8.jpg" class="card-img-top" alt="Elena Vasquez" style="object-fit:cover;height:220px;">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">Elena Vasquez</h5>
                    <p class="card-text text-muted mb-2">Sculpture Master</p>
                    <span class="badge bg-success mb-2">80 Works</span>
                    <div>
                    <i class="fas fa-star text-warning"></i> 4.9
                    </div>
                </div>
                </div>
            </div>
            <!-- Artist Card 9 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 artist-glow">
                <img src="images/artist/ar9.jpg" class="card-img-top" alt="Thomas Brown" style="object-fit:cover;height:220px;">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">Thomas Brown</h5>
                    <p class="card-text text-muted mb-2">Architecture Art</p>
                    <span class="badge bg-info mb-2">95 Works</span>
                    <div>
                    <i class="fas fa-star text-warning"></i> 4.8
                    </div>
                </div>
                </div>
            </div>
            <!-- Artist Card 10 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 artist-glow">
                <img src="images/artist/ar10.jpg" class="card-img-top" alt="Amara Johnson" style="object-fit:cover;height:220px;">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">Amara Johnson</h5>
                    <p class="card-text text-muted mb-2">Modern Sculptor</p>
                    <span class="badge bg-primary mb-2">22 Works</span>
                    <div>
                    <i class="fas fa-star text-warning"></i> 4.7
                    </div>
                </div>
                </div>
            </div>
            <!-- Artist Card 11 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 artist-glow">
                <img src="images/artist/ar11.jpg" class="card-img-top" alt="Maya Patel" style="object-fit:cover;height:220px;">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">Maya Patel</h5>
                    <p class="card-text text-muted mb-2">Acrylic Specialist</p>
                    <span class="badge bg-success mb-2">30 Works</span>
                    <div>
                    <i class="fas fa-star text-warning"></i> 4.6
                    </div>
                </div>
                </div>
            </div>
            <!-- Artist Card 12 -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 artist-glow">
                <img src="images/artist/ar12.jpg" class="card-img-top" alt="Chen Wei" style="object-fit:cover;height:220px;">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">Chen Wei</h5>
                    <p class="card-text text-muted mb-2">Sculpture & Mixed Media</p>
                    <span class="badge bg-info mb-2">27 Works</span>
                    <div>
                    <i class="fas fa-star text-warning"></i> 4.8
                    </div>
                </div>
                </div>
            </div>
            </div>
        </section>
        <style>
            .artist-glow {
            box-shadow: 0 0 16px 2px rgba(99,102,241,0.25), 0 2px 10px rgba(0,0,0,0.08);
            transition: box-shadow 0.3s;
            }
            .artist-glow:hover {
            box-shadow: 0 0 32px 8px rgba(99,102,241,0.45), 0 8px 32px rgba(236,72,153,0.18), 0 2px 10px rgba(0,0,0,0.12);
            }
        </style>

        <!-- Custom Order Section -->
        <section class="custom-order" id="custom">
            <div class="custom-order-content">
                <h2>Commission Custom Artwork</h2>
                <p class="text-center">Work directly with our artists to create something unique for you</p>
                <form action="submit_commission.php" method="POST" id="commissionForm">
                    <div class="order-form">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="name" id="name" placeholder="Your Name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control" name="email" id="email" placeholder="Email Address" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <select class="form-select" name="medium" id="medium" required>
                                    <option value="">Select Art Medium</option>
                                    <option>Watercolor</option>
                                    <option>Acrylic</option>
                                    <option>Oil Painting</option>
                                    <option>Sculpture</option>
                                    <option>Mixed Media</option>
                                </select>
                                <input type="text" class="form-control" name="com_artist" id="com_artist" placeholder="Preferred Artist (optional)">
                            </div>
                            <div class="col-md-6">
                                <select class="form-select" name="size" id="size" required>
                                    <option value="">Select Size</option>
                                    <option>Small (12&quot; x 16&quot;)</option>
                                    <option>Medium (16&quot; x 20&quot;)</option>
                                    <option>Large (24&quot; x 32&quot;)</option>
                                    <option>Extra Large (36&quot; x 48&quot;)</option>
                                </select>
                                <input type="tel" class="form-control" name="ph_no" id="ph_no" placeholder="Phone Number" required>
                            </div>
                        </div>
                        <textarea class="form-control" name="vision" id="vision" rows="4" placeholder="Describe your vision..." required></textarea>
                        <div class="text-center">
                            <button type="submit" class="btn btn-custom" id="submitBtn" disabled>
                                <i class="fas fa-paper-plane me-2"></i>Submit Commission Request
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
        <script>
            // Enable submit only if all required fields are filled
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.getElementById('commissionForm');
                const submitBtn = document.getElementById('submitBtn');
                const requiredFields = ['name', 'email', 'medium', 'size', 'vision', 'ph_no', 'com_artist'];

                function checkForm() {
                    let allFilled = true;
                    requiredFields.forEach(function(id) {
                        const el = document.getElementById(id);
                        if (!el.value.trim()) {
                            allFilled = false;
                        }
                    });
                    submitBtn.disabled = !allFilled;
                }

                requiredFields.forEach(function(id) {
                    document.getElementById(id).addEventListener('input', checkForm);
                });

                checkForm();
            });
        </script>
   

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script>
        // Art data structure - Update these paths to match your images folder structure
        const artData = {
            watercolor: [
                { title: "Serene Landscape", artist: "Emily Watson", price: "$450", image: "images/watercolor/serene-landscape.jpg", icon: "fas fa-mountain" },
                { title: "Spring Blooms", artist: "Sarah Chen", price: "$320", image: "images/watercolor/spring-blooms.jpg", icon: "fas fa-leaf" },
                { title: "Ocean Dreams", artist: "Maria Rodriguez", price: "$380", image: "images/watercolor/ocean-dreams.jpg", icon: "fas fa-water" },
                { title: "Cloudy Skies", artist: "James Park", price: "$290", image: "images/watercolor/cloudy-skies.jpg", icon: "fas fa-cloud" },
                { title: "Garden Paradise", artist: "Lisa Kim", price: "$410", image: "images/watercolor/garden-paradise.jpg", icon: "fas fa-flower" }
            ],
            acrylic: [
                { title: "Urban Symphony", artist: "David Chen", price: "$680", image: "images/acrylic/urban-symphony.jpg", icon: "fas fa-city" },
                { title: "Burning Passion", artist: "Alex Turner", price: "$520", image: "images/acrylic/burning-passion.jpg", icon: "fas fa-fire" },
                { title: "Love Abstract", artist: "Luna Martinez", price: "$590", image: "images/acrylic/love-abstract.jpg", icon: "fas fa-heart" },
                { title: "Stellar Night", artist: "Rio Kim", price: "$720", image: "images/acrylic/stellar-night.jpg", icon: "fas fa-star" },
                { title: "Golden Hour", artist: "Maya Patel", price: "$640", image: "images/acrylic/golden-hour.jpg", icon: "fas fa-sun" }
            ],
            oil: [
                { title: "Renaissance Portrait", artist: "Leonardo Silva", price: "$1,200", image: "images/oil/renaissance-portrait.jpg", icon: "fas fa-portrait" },
                { title: "Ancient Oak", artist: "Vincent Moore", price: "$890", image: "images/oil/ancient-oak.jpg", icon: "fas fa-tree" },
                { title: "Wild Stallion", artist: "Isabella Garcia", price: "$1,050", image: "images/oil/wild-stallion.jpg", icon: "fas fa-horse" },
                { title: "Gothic Cathedral", artist: "Thomas Brown", price: "$980", image: "images/oil/gothic-cathedral.jpg", icon: "fas fa-church" },
                { title: "Still Life", artist: "Sophie White", price: "$750", image: "images/oil/still-life.jpg", icon: "fas fa-wine-glass" }
            ],
            sculpture: [
                { title: "Human Form", artist: "Marcus Stone", price: "$2,500", image: "images/sculpture/human-form.jpg", icon: "fas fa-user" },
                { title: "Freedom Bird", artist: "Elena Vasquez", price: "$1,800", image: "images/sculpture/freedom-bird.jpg", icon: "fas fa-dove" },
                { title: "Endless Loop", artist: "Roberto Fernandez", price: "$3,200", image: "images/sculpture/endless-loop.jpg", icon: "fas fa-infinity" },
                { title: "Unity", artist: "Amara Johnson", price: "$2,100", image: "images/sculpture/unity.jpg", icon: "fas fa-hands" },
                { title: "Mountain Peak", artist: "Chen Wei", price: "$2,800", image: "images/sculpture/mountain-peak.jpg", icon: "fas fa-mountain" }
            ],
            mixed: [
                { title: "Digital Dreams", artist: "Alex Rivera", price: "$850", image: "images/mixed/digital-dreams.jpg", icon: "fas fa-laptop" },
                { title: "Nature Fusion", artist: "Sakura Tanaka", price: "$920", image: "images/mixed/nature-fusion.jpg", icon: "fas fa-seedling" },
                { title: "Urban Jungle", artist: "Marcus Johnson", price: "$1,100", image: "images/mixed/urban-jungle.jpg", icon: "fas fa-building" },
                { title: "Time Capsule", artist: "Elena Petrov", price: "$780", image: "images/mixed/time-capsule.jpg", icon: "fas fa-clock" },
                { title: "Emotional Spectrum", artist: "David Kim", price: "$950", image: "images/mixed/emotional-spectrum.jpg", icon: "fas fa-rainbow" }
            ]
        };

        // Artist data structure
        const artistData = {
            emerging: [
                { name: "Emily Watson", medium: "Watercolor Specialist", works: 15, sold: 8, rating: 4.8, image: "images/artists/emily-watson.jpg" },
                { name: "Alex Rivera", medium: "Mixed Media Artist", works: 12, sold: 6, rating: 4.6, image: "images/artists/alex-rivera.jpg" },
                { name: "Sarah Chen", medium: "Nature Watercolors", works: 18, sold: 11, rating: 4.9, image: "images/artists/sarah-chen.jpg" }
            ],
            established: [
                { name: "Leonardo Silva", medium: "Oil Paintings", works: 45, sold: 32, rating: 4.9, image: "images/artists/leonardo-silva.jpg" },
                { name: "Marcus Stone", medium: "Sculptor", works: 28, sold: 19, rating: 4.8, image: "images/artists/marcus-stone.jpg" },
                { name: "Isabella Garcia", medium: "Equine Art", works: 35, sold: 24, rating: 4.7, image: "images/artists/isabella-garcia.jpg" }
            ],
            masters: [
                { name: "Vincent Moore", medium: "Landscape Master", works: 120, sold: 95, rating: 5.0, image: "images/artists/vincent-moore.jpg" },
                { name: "Elena Vasquez", medium: "Sculpture Master", works: 80, sold: 68, rating: 4.9, image: "images/artists/elena-vasquez.jpg" },
                { name: "Thomas Brown", medium: "Architecture Art", works: 95, sold: 78, rating: 4.8, image: "images/artists/thomas-brown.jpg" }
            ]
        };

        // Function to create art cards
        function createArtCard(item, category) {
            const card = document.createElement('div');
            card.className = `art-card ${category}`;
            
            card.innerHTML = `
                <div class="art-image">
                    <img src="${item.image}" alt="${item.title}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="art-image-fallback" style="display: none;">
                        <i class="${item.icon}"></i>
                    </div>
                </div>
                <div class="art-info">
                    <div class="art-title">${item.title}</div>
                    <div class="art-artist">by ${item.artist}</div>
                    <div class="art-price">${item.price}</div>
                </div>
            `;
            // Fallback icon logic
            card.querySelector('img').addEventListener('error', function() {
                this.style.display = 'none';
                this.parentNode.querySelector('.art-image-fallback').style.display = 'flex';
            });
            return card;
        }
</script>
<!-- Explore More Section -->
<section class="container my-5">
    <h2 class="text-center mb-4" style="font-weight:500;">Explore more</h2>
    <div class="row justify-content-center g-4">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="explore-card position-relative" style="background-image:url('images/water/w4.jpg');">
                <a href="user_view_report.php" class="explore-link">
                    <span style="font-size:2rem; font-weight:700;"><b>Reports</b></span>
                </a>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="explore-card position-relative" style="background-image:url('images/water/w7.jpg');">
                <a href="user_view_news.php" class="explore-link">
                     <span style="font-size:2rem; font-weight:700;"><b>News</b></span>
                </a>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="explore-card position-relative" style="background-image:url('images/mix/m6.jpg');">
                <a href="stories.php" class="explore-link">
                    <span>Stories</span>
                </a>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="explore-card position-relative" style="background-image:url('images/acrylic/a5.jpg');">
                <a href="buy_artworks.php" class="explore-link">
                    <span>Collections</span>
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.explore-card {
    height: 200px;
    border-radius: 16px;
    background-size: cover;
    background-position: center;
    box-shadow: 0 2px 16px rgba(0,0,0,0.10);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
    transition: transform 0.2s, box-shadow 0.2s;
}
.explore-card:hover {
    transform: translateY(-4px) scale(1.03);
    box-shadow: 0 6px 24px rgba(99,102,241,0.18);
}
.explore-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%; height: 100%;
    color: #fff;
    font-size: 1.6rem;
    font-weight: 600;
    text-decoration: none;
    background: rgba(0,0,0,0.32);
    transition: background 0.2s;
}
.explore-link:hover {
    background: rgba(99,102,241,0.32);
    color: #fff;
}




</style>

    ...
    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <!-- Your other scripts -->

    <!-- Footer -->
    <footer class="text-center py-4 mt-5" style="background: #f3f4f6; color: #6366f1; font-weight: 500;">
        <div>
            &copy; <?php echo date("Y"); ?> RP Artscape &middot; All rights reserved.
        </div>
        <div style="font-size: 0.95em; color: #6b7280;">
            Made by Prajwal S & Rahul O P 
        </div>
    </footer>
</body>
</html>
<?php
session_start();
echo "Welcome, " . (isset($_SESSION["username"]) ? htmlspecialchars($_SESSION["username"]) : "");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Art Gallery</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(120, 119, 198, 0.2) 0%, transparent 50%);
            z-index: -1;
        }

        header {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.6));
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            padding: 30px 20px;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            font-size: 2.5rem;
            font-weight: 300;
            letter-spacing: 3px;
            text-transform: uppercase;
            background: linear-gradient(135deg, #fff, #f0f0f0);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.5);
        }

        nav {
            background: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(15px);
            padding: 20px;
            display: flex;
            gap: 30px;
            justify-content: center;
            flex-wrap: wrap;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 12px 24px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        nav a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        nav a:hover::before {
            left: 100%;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .section {
            padding: 40px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        h2 {
            margin-bottom: 30px;
            color: white;
            font-size: 2rem;
            font-weight: 300;
            text-align: center;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4);
            border-radius: 2px;
        }

        form, table {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.2);
            margin-top: 30px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        form::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4);
            background-size: 400% 400%;
            animation: gradientShift 3s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        input, textarea, select {
            width: 100%;
            padding: 15px 20px;
            margin-top: 15px;
            border: 2px solid rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 1);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button {
            padding: 15px 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 50px;
            margin-top: 20px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        button:hover::before {
            left: 100%;
        }

        button:hover {
            background: linear-gradient(135deg, #764ba2, #667eea);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        button:active {
            transform: translateY(-1px);
        }

        #list {
            text-align: center;
        }

        #list a {
            display: inline-block;
            margin: 10px;
            padding: 15px 30px;
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        #list a:hover {
            background: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            color: #667eea;
        }

        /* Floating particles animation */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: float 20s infinite linear;
        }

        .particle:nth-child(1) { left: 10%; animation-delay: 0s; }
        .particle:nth-child(2) { left: 20%; animation-delay: 2s; }
        .particle:nth-child(3) { left: 30%; animation-delay: 4s; }
        .particle:nth-child(4) { left: 40%; animation-delay: 6s; }
        .particle:nth-child(5) { left: 50%; animation-delay: 8s; }
        .particle:nth-child(6) { left: 60%; animation-delay: 10s; }
        .particle:nth-child(7) { left: 70%; animation-delay: 12s; }
        .particle:nth-child(8) { left: 80%; animation-delay: 14s; }
        .particle:nth-child(9) { left: 90%; animation-delay: 16s; }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        /* Responsive design */
        @media (max-width: 768px) {
            header h1 {
                font-size: 1.8rem;
                letter-spacing: 1px;
            }
            
            nav {
                gap: 15px;
            }
            
            nav a {
                padding: 10px 20px;
                font-size: 14px;
            }
            
            form, table {
                padding: 25px;
                margin: 20px 10px;
            }
            
            .section {
                padding: 30px 15px;
            }
        }

        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body>

<!-- Sidebar Toggle Button (Hamburger) -->
<div id="sidebarToggle" class="sidebar-toggle-btn" style="position:fixed;top:52px;left:18px;z-index:200;cursor:pointer;width:40px;height:40px;padding:6px 6px;">
    <span style="display:block;width:24px;height:4px;background:#8b5cf6;margin:5px 0;border-radius:2px;"></span>
    <span style="display:block;width:24px;height:4px;background:#8b5cf6;margin:5px 0;border-radius:2px;"></span>
    <span style="display:block;width:24px;height:4px;background:#8b5cf6;margin:5px 0;border-radius:2px;"></span>
</div>

<!-- Sidebar Start -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2>Admin</h2>
       
    </div>
    <ul class="sidebar-menu">
        <li class="active"><a href="#dashboard" style="color:inherit;text-decoration:none;"><i class="fas fa-th-large me-2"></i>Dashboard</a></li>
        <li><a href="#addArtist" style="color:inherit;text-decoration:none;"><i class="fas fa-user me-2"></i>Add Artist</a></li>
        <li><a href="#addArtwork" style="color:inherit;text-decoration:none;"><i class="fas fa-image me-2"></i>Add Artwork</a></li>
        <li><a href="#commissions" style="color:inherit;text-decoration:none;"><i class="fas fa-list me-2"></i>Commissions</a></li>
        <li><a href="#news" style="color:inherit;text-decoration:none;"><i class="fas fa-bullhorn me-2"></i>News & Updates</a></li>
        <li><a href="#reports" style="color:inherit;text-decoration:none;"><i class="fas fa-chart-bar me-2"></i>Reports</a></li>
        <li><a href="#list" style="color:inherit;text-decoration:none;"><i class="fas fa-cog me-2"></i>Settings</a></li>
    </ul>
</div>

<!-- Overlay for closing sidebar when clicking outside -->
<div id="sidebarOverlay" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.18);z-index:99;"></div>

<!-- Main Content Wrapper -->
<div class="main-content" style="margin-left:0;">
    <!-- Your main page content here -->
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.sidebar {
    position: fixed;
    left: -260px; /* hidden by default */
    top: 0; bottom: 0;
    width: 240px;
    background: #151a23;
    color: #bdbdbd;
    padding-top: 32px;
    z-index: 150;
    height: 100vh;
    transition: left 0.25s;
}
.sidebar.active {
    left: 0;
}
.sidebar-header {
    text-align: center;
    margin-bottom: 2rem;
}
.sidebar-header h2 {
    color: #8b5cf6;
    font-weight: 700;
    margin-bottom: 0.2rem;
    letter-spacing: 1px;
}
.sidebar-subtitle {
    font-size: 1rem;
    color: #bdbdbd;
    opacity: 0.7;
}
.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}
.sidebar-menu li {
    padding: 14px 32px;
    font-size: 1.08rem;
    cursor: pointer;
    border-radius: 8px 0 0 8px;
    transition: background 0.15s, color 0.15s;
    display: flex;
    align-items: center;
}
.sidebar-menu li.active,
.sidebar-menu li:hover {
    background: #23293a;
    color: #fff;
}
.sidebar-menu li i {
    margin-right: 12px;
    font-size: 1.1em;
}
.sidebar-toggle-btn {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(99,102,241,0.08);
    padding: 8px 10px;
    transition: background 0.2s;
}
.sidebar-toggle-btn:hover {
    background: #ede9fe;
}
@media (max-width: 768px) {
    .sidebar {
        width: 80vw;
        min-width: 180px;
        max-width: 320px;
    }
}
</style>

<script>
const sidebar = document.getElementById('sidebar');
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebarOverlay = document.getElementById('sidebarOverlay');

sidebarToggle.onclick = function(e) {
    sidebar.classList.add('active');
    sidebarOverlay.style.display = 'block';
};
sidebarOverlay.onclick = function() {
    sidebar.classList.remove('active');
    sidebarOverlay.style.display = 'none';
};
// Optional: Hide sidebar if window is resized to desktop
window.addEventListener('resize', function() {
    if(window.innerWidth > 900) {
        sidebar.classList.remove('active');
        sidebarOverlay.style.display = 'none';
    }
});
</script>


<div class="particles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
</div>

<header>
    <h1>Art Gallery Admin Dashboard</h1>
</header>

<nav>
    <a href="#addArtist">Add Artist</a>
    <a href="#addArtwork">Add Artwork</a>
    <a href="#news">Post News</a>
    <a href="#reports">Upload Report</a>
    <a href="#list">View Lists</a>
</nav>

<div class="container my-4">
  <div class="row g-4">
    <div class="col-12 col-md-3">
      <div class="summary-card">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="summary-title">TOTAL ARTISTS</div>
            <div class="summary-value">24</div>
            <div class="summary-growth text-success">↑ +3 this month</div>
          </div>
          <div class="summary-icon" style="background: linear-gradient(135deg,#8b5cf6,#ec4899);">
            <i class="fas fa-palette"></i>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-3">
      <div class="summary-card">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="summary-title">ARTWORKS</div>
            <div class="summary-value">156</div>
            <div class="summary-growth text-success">↑ +12 this week</div>
          </div>
          <div class="summary-icon" style="background: linear-gradient(135deg,#fbbf24,#f59e42);">
            <i class="fas fa-image"></i>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-3">
      <div class="summary-card">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="summary-title">COMMISSIONS</div>
            <div class="summary-value">8</div>
            <div class="summary-growth text-success">↑ +2 pending</div>
          </div>
          <div class="summary-icon" style="background: linear-gradient(135deg,#34d399,#10b981);">
            <i class="fas fa-handshake"></i>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-3">
      <div class="summary-card">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="summary-title">MONTHLY VIEWS</div>
            <div class="summary-value">2.4k</div>
            <div class="summary-growth text-success">↑ +15% growth</div>
          </div>
          <div class="summary-icon" style="background: linear-gradient(135deg,#ec4899,#f43f5e);">
            <i class="fas fa-eye"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>



<!-- Font Awesome CDN (if not already included) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
.summary-card {
  background: #fff;
  border-radius: 18px;
  box-shadow: 0 2px 12px rgba(99,102,241,0.08);
  padding: 28px 22px 22px 22px;
  min-height: 160px;
  position: relative;
  overflow: hidden;
  border-top: 4px solid #ec4899;
  transition: box-shadow 0.2s;
}
.summary-card:hover {
  box-shadow: 0 6px 24px rgba(99,102,241,0.16);
}
.summary-title {
  font-size: 1.05rem;
  color: #6b7280;
  letter-spacing: 1px;
  font-weight: 500;
}
.summary-value {
  font-size: 2.1rem;
  font-weight: 700;
  color: #23293a;
  margin-bottom: 0.2rem;
}
.summary-growth {
  font-size: 1rem;
  font-weight: 500;
  margin-top: 0.2rem;
}
.summary-icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 1.7rem;
  margin-left: 10px;
  box-shadow: 0 2px 8px rgba(99,102,241,0.10);
}
@media (max-width: 991px) {
  .summary-card { margin-bottom: 18px; }
}
</style>
<!-- Admin Dashboard Quick Actions -->
<div class="dashboard-actions py-5" style="background:Transparent;">
  <div class="container">
    <div class="row justify-content-center g-4">
      <div class="col-12 col-md-3">
        <div class="action-box text-center bg-white rounded-4 p-4 h-100 shadow-sm">
          <div class="mb-3" style="font-size:2.5rem; color:#6366f1;">
            <i class="fas fa-user-plus"></i>
          </div>
          <h4 class="fw-bold mb-2">Add Artist</h4>
          <div class="text-muted">Register a new artist to the gallery</div>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="action-box text-center bg-white rounded-4 p-4 h-100 shadow-sm">
          <div class="mb-3" style="font-size:2.5rem; color:#6366f1;">
            <i class="fas fa-plus-circle"></i>
          </div>
          <h4 class="fw-bold mb-2">Add Artwork</h4>
          <div class="text-muted">Upload new artwork to the collection</div>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="action-box text-center bg-white rounded-4 p-4 h-100 shadow-sm">
          <div class="mb-3" style="font-size:2.5rem; color:#6366f1;">
            <i class="fas fa-pen-square"></i>
          </div>
          <h4 class="fw-bold mb-2">Post News</h4>
          <div class="text-muted">Share gallery updates and announcements</div>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="action-box text-center bg-white rounded-4 p-4 h-100 shadow-sm">
          <div class="mb-3" style="font-size:2.5rem; color:#6366f1;">
            <i class="fas fa-list"></i>
          </div>
          <h4 class="fw-bold mb-2">View Commissions</h4>
          <div class="text-muted">Manage customer commission requests</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="section" id="addArtist">
    <h2>Add Artist</h2>
    <form action="add_artist.php" method="post" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Artist Name" required>
        <textarea name="bio" placeholder="Biography"></textarea>
        <input type="file" name="image">
        <button type="submit">Add Artist</button>
    </form>
</div>

<div class="section" id="addArtwork">
    <h2>Add Artwork</h2>
    <form action="add_artwork.php" method="post" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Artwork Title" required>
        <select name="artist_id">
            <option value="">Select Artist</option>
            <?php
            $conn = new mysqli("localhost", "root", "", "artg");
            if ($conn->connect_error) {
            echo '<option disabled>Error loading artists</option>';
            } else {
            $result = $conn->query("SELECT id, name FROM artist ORDER BY name ASC");
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                echo '<option value="' . htmlspecialchars($row['id']) . '">' . htmlspecialchars($row['name']) . '</option>';
                }
            } else {
                echo '<option disabled>No artists found</option>';
            }
            $conn->close();
            }
            ?>
        </select>
        <input type="file" name="image">
        <textarea name="description" placeholder="Description"></textarea>
        <input type="text" name="category" placeholder="Category (Optional)">
        <input type="text" name="artist_id" placeholder="Artist ID (Optional)">
        <button type="submit">Add Artwork</button>
    </form>
</div>

<div class="section" id="deleteArtwork">
    <h2>Delete Artwork</h2>
    <form action="#deleteArtwork" method="post">
        <input type="number" name="artwork_id" placeholder="Enter Artwork ID to Delete" required>
        <button type="submit" name="delete_artwork">Delete Artwork</button>
    </form>
    <?php
    if (isset($_POST['delete_artwork'])) {
        $artwork_id = intval($_POST['artwork_id']);
        $conn = new mysqli("localhost", "root", "", "artg");
        if ($conn->connect_error) {
            echo "<div style='color:red;'>Database connection failed.</div>";
        } else {
            $stmt = $conn->prepare("DELETE FROM artwork WHERE id = ?");
            $stmt->bind_param("i", $artwork_id);
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo "<div style='color:green;'><b style='color:white;'>Artwork with ID $artwork_id deleted successfully.</b></div>";
                } else {
                    echo "<div style='color:orange;'><b style='color:white;'>No artwork found with ID $artwork_id.</b></div>";
                }
            } else {
                echo "<div style='color:red;'>Error deleting artwork.</div>";
            }
            $stmt->close();
            $conn->close();
        }
    }
    ?>
</div>

<div class="section" id="news">
    <h2>Post News</h2>
    <form action="post_news.php" method="post">
        <input type="text" name="title" placeholder="News Title">
        <textarea name="content" placeholder="News Content"></textarea>
        <button type="submit">Post News</button>
    </form>
</div>

<div class="section" id="reports">
    <h2>Upload Report</h2>
    <form action="upload_report.php" method="post">
        <input type="text" name="report_title" placeholder="Report Title">
        <textarea name="details" placeholder="Report Details"></textarea>
        <button type="submit">Upload Report</button>
    </form>
</div>


<?php
// Connect to your database
$conn = new mysqli("localhost", "root", "", "artg");

// Fetch all commissions
$sql = "SELECT id, name, email, medium, size, vision, ph_no, com_artist, created_at FROM commissions ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!-- Bootstrap CSS CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="section" id="commissions">
    <h2>Commission Requests</h2>
    <div class="table-responsive rounded-4 shadow-sm">
        <table class="table table-hover align-middle mb-0 bg-white rounded-4 overflow-hidden">
            <thead class="table-primary">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Medium</th>
                    <th scope="col">Size</th>
                    <th scope="col">Vision</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Preferred Artist</th>
                    <th scope="col">Requested At</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="text-center"><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['medium']); ?></td>
                            <td><?php echo htmlspecialchars($row['size']); ?></td>
                            <td><?php echo htmlspecialchars($row['vision']); ?></td>
                            <td><?php echo htmlspecialchars($row['ph_no']); ?></td>
                            <td><?php echo htmlspecialchars($row['com_artist']); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center text-secondary py-4">No commission requests found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $conn->close(); ?>


<div class="section" id="allUsers">
    <h2>All Users Details</h2>
    <form method="post">
        <button type="submit" name="show_users" style="padding:12px 28px;background:linear-gradient(135deg,#667eea,#764ba2);color:white;border:none;border-radius:50px;font-size:16px;font-weight:600;cursor:pointer;margin-bottom:24px;">ALL USERS DETAILS</button>
    </form>
    <?php
    if (isset($_POST['show_users'])) {
        $conn = new mysqli("localhost", "root", "", "artg");
        if ($conn->connect_error) {
            echo "<div style='color:red;'>Database connection failed.</div>";
        } else {
            $sql = "SELECT * FROM users";
            $result = $conn->query($sql);
            if ($result && $result->num_rows > 0) {
                echo '<div class="table-responsive rounded-4 shadow-sm" style="margin-top:18px;">';
                echo '<table class="table table-hover align-middle mb-0 bg-white rounded-4 overflow-hidden">';
                echo '<thead class="table-primary"><tr>';
                // Print table headers
                while ($fieldinfo = $result->fetch_field()) {
                    echo '<th>' . htmlspecialchars($fieldinfo->name) . '</th>';
                }
                echo '</tr></thead><tbody>';
                // Print table rows
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    foreach ($row as $cell) {
                        echo '<td>' . htmlspecialchars($cell) . '</td>';
                    }
                    echo '</tr>';
                }
                echo '</tbody></table></div>';
            } else {
                echo "<div style='color:orange;'>No users found.</div>";
            }
            $conn->close();
        }
    }
    ?>
</div>

<div class="section" id="list">
    <h2>All Artists & Artworks</h2>
    <!-- You can fetch and display using PHP in table format -->
    <a href="view_artists.php">View Artists</a> | <a href="view_artworks.php">View Artworks</a>
</div>

</body>
</html>
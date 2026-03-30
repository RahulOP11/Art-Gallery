<?php
// Start session if needed
session_start();

// Database connection (update with your credentials)
$host = "localhost";
$user = "root";
$pass = ""; // your DB password
$db = "artg"; // your DB name

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Initialize message variable
$signup_message = "";
$signup_message_type = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $role = $_POST['role'];
  $username = $conn->real_escape_string($_POST['username']);
  $email = $conn->real_escape_string($_POST['email']);
  $password = $_POST['password'];
  $confirmPassword = $_POST['confirmPassword'];

  // Admin code check
  if ($role === 'admin') {
    $admin_code = isset($_POST['admin_code']) ? $_POST['admin_code'] : '';
    if ($admin_code !== '9907') {
      $signup_message = "Enter valid Admin code";
      $signup_message_type = "error";
    }
  }

  // Basic validation
  $errors = [];
  if (strlen($username) < 3) $errors[] = "Username must be at least 3 characters long";
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address";
  if ($password !== $confirmPassword) $errors[] = "Passwords do not match";
  if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters long";

  // Check if username or email exists
  $check = $conn->query("SELECT * FROM users WHERE username='$username' OR email='$email'");
  if ($check && $check->num_rows > 0) $errors[] = "Username or email already exists";

  if (empty($signup_message) && empty($errors)) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (role, username, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $role, $username, $email, $hashedPassword);

    if ($stmt->execute()) {
      $signup_message = "Account created successfully! You can now login.";
      $signup_message_type = "success";
    } else {
      $signup_message = "Error: " . $stmt->error;
      $signup_message_type = "error";
    }
    $stmt->close();
  } elseif (empty($signup_message) && !empty($errors)) {
    $signup_message = implode("<br>", $errors);
    $signup_message_type = "error";
  }
}
?>
<script>
// Show/hide admin code field based on role selection
document.addEventListener('DOMContentLoaded', function() {
  const roleSelect = document.getElementById('signupRole');
  const form = document.getElementById('signupFormElement');
  let adminCodeGroup = document.getElementById('adminCodeGroup');

  function toggleAdminCode() {
    if (roleSelect.value === 'admin') {
      if (!adminCodeGroup) {
        adminCodeGroup = document.createElement('div');
        adminCodeGroup.className = 'form-group';
        adminCodeGroup.id = 'adminCodeGroup';
        adminCodeGroup.innerHTML = `
          <label for="adminCode">Admin Code:</label>
          <input type="password" name="admin_code" id="adminCode" placeholder="Enter Admin Code" required>
        `;
        form.insertBefore(adminCodeGroup, form.children[1]);
      }
    } else {
      if (adminCodeGroup) {
        adminCodeGroup.remove();
        adminCodeGroup = null;
      }
    }
  }

  roleSelect.addEventListener('change', toggleAdminCode);
  toggleAdminCode();
});
</script>
<?php if (isset($signup_message) && $signup_message !== ""): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var alertDiv = document.getElementById('signupAlert');
      alertDiv.innerHTML = `<div class="alert alert-<?php echo $signup_message_type === 'success' ? 'success' : 'error'; ?>"><?php echo $signup_message; ?></div>`;
    });
  </script>
<?php endif; ?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Art Gallery - Sign Up</title>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:wght@700&display=swap');
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    

    body {
      font-family: 'Montserrat', sans-serif;
      background: linear-gradient(45deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%);
      background-size: 400% 400%;
      animation: gradientShift 120s ease infinite;
      height: 100vh;
      overflow: hidden;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      25% { background-position: 100% 50%; }
      50% { background-position: 50% 100%; }
      75% { background-position: 100% 0%; }
      100% { background-position: 0% 50%; }
    }

    /* Animated background patterns */
    .pattern-container {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 0;
      opacity: 0.4;
    }

    .floating-shape {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(8px);
      animation: float 45s infinite linear;
    }

    .floating-shape:nth-child(1) {
      width: 80px;
      height: 80px;
      top: -80px;
      left: 10%;
      animation-delay: 0s;
      animation-duration: 60s;
    }

    .floating-shape:nth-child(2) {
      width: 120px;
      height: 120px;
      top: -120px;
      left: 60%;
      animation-delay: 15s;
      animation-duration: 70s;
    }

    .floating-shape:nth-child(3) {
      width: 60px;
      height: 60px;
      top: -60px;
      left: 80%;
      animation-delay: 30s;
      animation-duration: 50s;
    }

    .floating-shape:nth-child(4) {
      width: 100px;
      height: 100px;
      top: -100px;
      left: 30%;
      animation-delay: 45s;
      animation-duration: 80s;
    }

    .floating-shape:nth-child(5) {
      width: 140px;
      height: 140px;
      top: -140px;
      left: 85%;
      animation-delay: 20s;
      animation-duration: 65s;
    }

    .floating-shape:nth-child(6) {
      width: 90px;
      height: 90px;
      top: -90px;
      left: 45%;
      animation-delay: 35s;
      animation-duration: 55s;
    }

    @keyframes float {
      from {
        transform: translateY(0) rotate(0deg);
        opacity: 0;
      }
      10% {
        opacity: 0.6;
      }
      90% {
        opacity: 0.6;
      }
      to {
        transform: translateY(calc(100vh + 200px)) rotate(360deg);
        opacity: 0;
      }
    }

    /* Additional geometric patterns */
    .geometric-pattern {
      position: absolute;
      width: 200px;
      height: 200px;
      background: rgba(255, 255, 255, 0.03);
      border: 2px solid rgba(255, 255, 255, 0.06);
      animation: rotate 90s linear infinite;
    }

    .geometric-pattern:nth-child(7) {
      top: 20%;
      left: 5%;
      border-radius: 20%;
      animation-duration: 110s;
    }

    .geometric-pattern:nth-child(8) {
      top: 60%;
      right: 10%;
      transform: rotate(45deg);
      animation-duration: 100s;
      animation-direction: reverse;
    }

    @keyframes rotate {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    /* Main signup container */
    .signup-container {
      position: relative;
      z-index: 10;
      width: 100%;
      max-width: 420px;
      padding: 20px;
    }
    .signup-box {
      background: rgba(255, 255, 255, 0.98);
      max-height: 650px;
      min-height: 520px;
      backdrop-filter: blur(30px);
      padding: 48px 36px 36px 36px;
      border-radius: 28px;
      box-shadow: 0 18px 48px rgba(102, 126, 234, 0.18), 
        0 2px 24px rgba(120, 52, 255, 0.10), 
        0 0 0 2px rgba(255, 255, 255, 0.5);
            border: 2.5px solid rgba(102, 126, 234, 0.13);
            animation: slideInUp 0.8s cubic-bezier(.77,0,.18,1);
            position: relative;
            overflow-y: auto;
            overflow-x: hidden;
            transition: box-shadow 0.3s, border 0.3s;
            scrollbar-width: thin;
            scrollbar-color: #764ba2 #e0e7ff;
        }
        .signup-box::-webkit-scrollbar {
            width: 8px;
            background: #e0e7ff;
            border-radius: 8px;
        }
        .signup-box::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px;
        }
        .signup-box::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        }
    .signup-box:hover {
      box-shadow: 0 28px 64px rgba(102, 126, 234, 0.22), 
            0 4px 32px rgba(120, 52, 255, 0.13);
      border: 2.5px solid #764ba2;
    }

    @keyframes slideInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .signup-box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.15), transparent);
      transform: translateX(-100%);
      animation: shimmer 8s infinite;
    }

    @keyframes shimmer {
      0% { transform: translateX(-100%); }
      50% { transform: translateX(100%); }
      100% { transform: translateX(100%); }
    }

    .signup-box h2 {
      text-align: center;
      margin-bottom: 30px;
      font-family: 'Playfair Display', serif;
      color: #333;
      font-size: 2rem;
      position: relative;
      z-index: 1;
    }

    .signup-box h2::after {
      content: "";
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: linear-gradient(to right, #667eea, #764ba2);
      border-radius: 4px;
    }

    .form-group {
      margin-bottom: 25px;
      position: relative;
    }

    .signup-box label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #555;
      font-size: 14px;
    }

    .signup-box select,
    .signup-box input {
      width: 100%;
      padding: 15px 20px;
      border: 2px solid rgba(102, 126, 234, 0.2);
      border-radius: 12px;
      font-size: 16px;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      position: relative;
      z-index: 1;
    }

    .signup-box select:focus,
    .signup-box input:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.2);
      background: white;
      transform: translateY(-2px);
    }

    .signup-box .error-message {
      color: #e53e3e;
      font-size: 12px;
      margin-top: 5px;
      display: none;
    }

    .signup-box button {
      width: 100%;
      padding: 16px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      color: white;
      font-weight: bold;
      font-size: 16px;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-top: 10px;
    }

    .signup-box button:hover {
      background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
    }

    .signup-box button:active {
      transform: translateY(-1px);
      box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .signup-box button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.5s;
    }

    .signup-box button:hover::before {
      left: 100%;
    }

    .login-link {
      margin-top: 25px;
      text-align: center;
    }

    .login-link a {
      color: #667eea;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
      position: relative;
    }

    .login-link a:hover {
      color: #5a67d8;
      text-shadow: 0 0 8px rgba(102, 126, 234, 0.3);
    }

    .login-link a::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 2px;
      background: linear-gradient(to right, #667eea, #764ba2);
      transition: width 0.3s ease;
    }

    .login-link a:hover::after {
      width: 100%;
    }

    /* Alert styles */
    .alert {
      padding: 15px 20px;
      margin-bottom: 25px;
      border-radius: 12px;
      font-weight: 500;
      font-size: 14px;
      position: relative;
      z-index: 1;
    }

    .alert-success {
      background: linear-gradient(135deg, rgba(72, 187, 120, 0.1), rgba(56, 178, 172, 0.1));
      color: #2F855A;
      border: 2px solid rgba(72, 187, 120, 0.3);
      backdrop-filter: blur(10px);
    }

    .alert-error {
      background: linear-gradient(135deg, rgba(245, 101, 101, 0.1), rgba(229, 62, 62, 0.1));
      color: #C53030;
      border: 2px solid rgba(245, 101, 101, 0.3);
      backdrop-filter: blur(10px);
    }

    /* Input error styling */
    .input-error {
      border-color: #f56565 !important;
      box-shadow: 0 0 0 4px rgba(245, 101, 101, 0.2) !important;
    }

    /* Back button */
    .back-button {
      position: absolute;
      top: 30px;
      left: 30px;
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(20px);
      border: 2px solid rgba(255, 255, 255, 0.4);
      border-radius: 50px;
      padding: 12px 24px;
      color: white;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
      z-index: 20;
      font-size: 14px;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .back-button:hover {
      background: rgba(255, 255, 255, 0.35);
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    /* Responsive design */
    @media (max-width: 480px) {
      .signup-container {
        padding: 10px;
      }
      
      .signup-box {
        padding: 30px 20px;
      }
      
      .back-button {
        top: 20px;
        left: 20px;
        padding: 10px 20px;
        font-size: 12px;
      }
    }
  </style>
</head>

<body>
  <!-- Animated background patterns -->
  <div class="pattern-container">
    <div class="floating-shape"></div>
    <div class="floating-shape"></div>
    <div class="floating-shape"></div>
    <div class="floating-shape"></div>
    <div class="floating-shape"></div>
    <div class="floating-shape"></div>
    <div class="geometric-pattern"></div>
    <div class="geometric-pattern"></div>
  </div>

  <!-- Back button -->
  <a href="index.html" class="back-button" onclick="goBack()">← Back to Login</a>
  
  <!-- Main signup container -->
  <div class="signup-container">
    <div class="signup-box">
      <h2>Create Account</h2>
      <div id="signupAlert"></div>
      
       <form id="signupFormElement"  method="POST">
        <div class="form-group">
          <label for="signupRole">Register as:</label>
          <select name="role" id="signupRole" required>
            <option value="user">user</option>
            <option value="admin">admin</option>
          </select>
        </div>

        <div class="form-group">
          <label for="signupUsername">Username:</label>
          <input type="text" name="username" id="signupUsername" placeholder="Choose a unique username" required>
        </div>

        <div class="form-group">
          <label for="signupEmail">Email:</label>
          <input type="email" name="email" id="signupEmail" placeholder="Enter your email address" required>
        </div>

        <div class="form-group">
          <label for="signupPassword">Password:</label>
          <input type="password" name="password" id="signupPassword" placeholder="Create a strong password" required>
        </div>

        <div class="form-group">
          <label for="confirmPassword">Confirm Password:</label>
          <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Confirm your password" required>
        </div>

        <button type="submit">Create Account</button>
      </form>
       
      <div class="login-link">
        <p>Already have an account? <a href="index.html" onclick="goBack()">Sign in instead</a></p>
      </div>
    </div>
  </div>

  <script>
    function goBack() {
      // Navigate back to the login page
      window.location.href = 'index.html';
    }

    function showAlert(elementId, message, type) {
      const alertDiv = document.getElementById(elementId);
      alertDiv.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
      setTimeout(() => {
        alertDiv.innerHTML = '';
      }, 5000);
    }

    // Simulated database using in-memory storage (localStorage won't work in artifacts)
    let users = [];

    function getUsers() {
      return users;
    }

    function saveUser(user) {
      users.push(user);
      // In a real application, you would save to localStorage:
      // localStorage.setItem('gallery_users', JSON.stringify(users));
    }

    function userExists(username, email) {
      return users.some(user => user.username === username || user.email === email);
    }

    // Form validation
    function validateForm(userData) {
      const errors = [];

      if (userData.username.length < 3) {
        errors.push('Username must be at least 3 characters long');
      }

      if (userData.password !== userData.confirmPassword) {
        errors.push('Passwords do not match');
      }

      if (userData.password.length < 6) {
        errors.push('Password must be at least 6 characters long');
      }

      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(userData.email)) {
        errors.push('Please enter a valid email address');
      }

      if (userExists(userData.username, userData.email)) {
        errors.push('Username or email already exists');
      }

      return errors;
    }

  
    // Add input event listeners to remove error styling when user starts typing
    document.querySelectorAll('input, select').forEach(input => {
      input.addEventListener('input', function() {
        this.classList.remove('input-error');
      });
    });

    // Add some interactive effects
    document.querySelectorAll('input').forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'scale(1.02)';
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'scale(1)';
      });
    });
  </script>
</body>
</html>
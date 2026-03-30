<?php
// Ensure this script is accessed via POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // Redirect to signup.html with an error message
    header('Location: signup.html?status=error&message=' . urlencode('Invalid request method.'));
    exit();
}

// --- Database Credentials ---
$host = 'localhost'; // Your database host
$db   = 'artg';       // Your database name
$user = 'your_mysql_username'; // <--- IMPORTANT: Replace with your actual MySQL username
$pass = 'your_mysql_password'; // <--- IMPORTANT: Replace with your actual MySQL password
$charset = 'utf8mb4';

// Data Source Name for PDO
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Log the error for debugging (never show detailed errors to users)
    error_log("Database connection error: " . $e->getMessage());
    // Redirect to signup.html with an error message
    header('Location: signup.html?status=error&message=' . urlencode('Database connection failed. Please try again later.'));
    exit();
}

// --- Get and Sanitize Input ---
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';
$role = $_POST['role'] ?? 'user'; // Default role

$errors = [];
$error_fields = []; // To track which fields had errors for re-styling

// --- Server-side Validation ---
if (empty($username)) {
    $errors[] = 'Username is required.';
    $error_fields[] = 'signupUsername';
} elseif (strlen($username) < 3) {
    $errors[] = 'Username must be at least 3 characters long.';
    $error_fields[] = 'signupUsername';
}

if (empty($email)) {
    $errors[] = 'Email is required.';
    $error_fields[] = 'signupEmail';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
    $error_fields[] = 'signupEmail';
}

if (empty($password)) {
    $errors[] = 'Password is required.';
    $error_fields[] = 'signupPassword';
    $error_fields[] = 'confirmPassword';
} elseif (strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters long.';
    $error_fields[] = 'signupPassword';
    $error_fields[] = 'confirmPassword';
}

if ($password !== $confirmPassword) {
    $errors[] = 'Passwords do not match.';
    $error_fields[] = 'signupPassword';
    $error_fields[] = 'confirmPassword';
}

// Validate role to prevent invalid options
if (!in_array($role, ['user', 'admin'])) {
    $errors[] = 'Invalid role selected.';
    $error_fields[] = 'signupRole';
}


// Check for existing username or email if no basic validation errors
if (empty($errors)) {
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            $errors[] = 'Username or email already exists.';
            // Determine which field exists to apply specific error styling
            $stmt_check_user = $pdo->prepare("SELECT username, email FROM users WHERE username = ? OR email = ?");
            $stmt_check_user->execute([$username, $email]);
            $existing_user = $stmt_check_user->fetch();

            if ($existing_user) {
                if ($existing_user['username'] === $username) {
                    $error_fields[] = 'signupUsername';
                }
                if ($existing_user['email'] === $email) {
                    $error_fields[] = 'signupEmail';
                }
            }
        }
    } catch (\PDOException $e) {
        error_log("Database query error (user check): " . $e->getMessage());
        $errors[] = 'An error occurred while checking user existence. Please try again.';
        $error_fields = []; // Clear specific fields if general DB error
    }
}

// --- Handle Errors or Proceed with Registration ---
if (!empty($errors)) {
    // If there are validation errors, redirect back to signup.html with error messages
    $message = implode('<br>', $errors);
    $redirect_url = 'signup.html?status=error&message=' . urlencode($message) .
                    '&old_username=' . urlencode($username) .
                    '&old_email=' . urlencode($email) .
                    '&old_role=' . urlencode($role) .
                    '&error_fields=' . urlencode(implode(',', array_unique($error_fields))); // Pass fields for styling
    header('Location: ' . $redirect_url);
    exit();
} else {
    // If no errors, hash password and insert into database
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $hashedPassword, $role]);

        // Redirect to index.html (login page) with a success message
        // You might need to add a similar JS snippet to index.html to display this message
        header('Location: index.html?status=success&message=' . urlencode('🎉 Account created successfully! Please log in.'));
        exit();

    } catch (\PDOException $e) {
        error_log("Database insert error: " . $e->getMessage());
        header('Location: signup.html?status=error&message=' . urlencode('Registration failed due to a server error. Please try again.'));
        exit();
    }
}
?>
--creation of users table 
CREATE TABLE users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE (email)
);

--creation of artist table
CREATE TABLE artist (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) DEFAULT NULL,
    bio TEXT DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (id)
);


-- creation of pay arts works file all artworks table
CREATE TABLE pay_artwork (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    price DECIMAL(10,2) DEFAULT NULL,
    section VARCHAR(100) DEFAULT NULL,
    artist_f VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (id)
);


--craetion of payment table 
CREATE TABLE orders (
    id INT(11) NOT NULL AUTO_INCREMENT,
    artwork_id INT(11) NOT NULL,
    buyer_name VARCHAR(100) NOT NULL,
    buyer_email VARCHAR(100) NOT NULL,
    nationality VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    state VARCHAR(50) NOT NULL,
    payment_method ENUM('cod', 'online') NOT NULL,
    payment_status ENUM('pending', 'successful') NOT NULL DEFAULT 'pending',
    order_time TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Creation of admin table 
CREATE TABLE admin (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
);


-- Creation of reports table 
CREATE TABLE reports (
    id INT(11) NOT NULL AUTO_INCREMENT,
    report_title VARCHAR(100) DEFAULT NULL,
    details TEXT DEFAULT NULL,
    report_date DATE DEFAULT NULL,
    PRIMARY KEY (id)
);


--creation of  pay-artwork table 
CREATE TABLE pay_artwork (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    artist_f VARCHAR(100),
    section VARCHAR(100),
    price DECIMAL(10,2),
    image_path VARCHAR(255)
    -- Add other fields as needed
);

--craetion of news table
CREATE TABLE news (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(100) DEFAULT NULL,
    content TEXT DEFAULT NULL,
    created_at DATE DEFAULT NULL,
    PRIMARY KEY (id)
);



--craetion of commissions table
CREATE TABLE commissions (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) DEFAULT NULL,
    email VARCHAR(255) DEFAULT NULL,
    medium VARCHAR(100) DEFAULT NULL,
    size VARCHAR(100) DEFAULT NULL,
    vision TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ph_no VARCHAR(20) DEFAULT NULL,
    com_artist VARCHAR(100) DEFAULT NULL,
    PRIMARY KEY (id)
);

--craetion of artwork table
CREATE TABLE artwork (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(100) DEFAULT NULL,
    artist_id INT(11) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    category_id INT(11) DEFAULT NULL,
    created_at DATE DEFAULT NULL,
    PRIMARY KEY (id)
);


--Fetch Artwork Details (do_payment.php, download_bill.php)
SELECT * FROM pay_artwork WHERE id = ?

-- Insert order into orders table (do_payment.php)
INSERT INTO orders (
    artwork_id, buyer_name, buyer_email, nationality, phone, address, state, payment_method, payment_status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)

-- Fetch Latest Artworks by Admins
SELECT artwork.title, artist.name AS artist_name, artwork.image, artwork.created_at
FROM artwork
JOIN artist ON artwork.artist_id = artist.id
ORDER BY artwork.created_at DESC
LIMIT 9

-- User Authentication Query
SELECT * FROM users WHERE username='$username' AND role='$role'

-- Insert into news table 
INSERT INTO news (title, content, created_at) VALUES (?, ?, CURDATE())

--Check if username or email already exists:
Check if username or email already exists:

--Fetch existing username or email for error field highlighting:
SELECT username, email FROM users WHERE username = ? OR email = ?

--Insert new user into the database:
INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)

--Check for existing user/email
SELECT * FROM users WHERE username='$username' OR email='$email'

--This query inserts a new row into the commissions table with the values provided from the form (name, email, medium, size, vision).
  INSERT INTO commissions (name, email, medium, size, vision) 
VALUES ('$name', '$email', '$medium', '$size', '$vision')

-- Insert the news report 
INSERT INTO reports (report_title, details, report_date) VALUES (?, ?, CURDATE())

--to view artworks , the artworks info 
SELECT artwork.title, artwork.image, artwork.description, artist.name as artist_name, categories.name as category 
FROM artwork 
JOIN artist ON artwork.artist_id = artist.id
JOIN categories ON artwork.category_id = categories.id";
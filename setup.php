<?php
/**
 * One-time setup script.
 * Visit http://localhost/HotelReservation/setup.php once, then delete this file.
 */

$host     = 'localhost';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    die("<b>Connection failed:</b> " . $e->getMessage());
}

$pdo->exec("CREATE DATABASE IF NOT EXISTS hotel_reservation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE hotel_reservation");

$pdo->exec("
CREATE TABLE IF NOT EXISTS admins (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$pdo->exec("
CREATE TABLE IF NOT EXISTS rooms (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    type        ENUM('Standard','Deluxe','Suite','Presidential') NOT NULL DEFAULT 'Standard',
    price       DECIMAL(10,2) NOT NULL,
    capacity    INT NOT NULL DEFAULT 2,
    description TEXT,
    image       VARCHAR(500) DEFAULT '',
    status      ENUM('available','unavailable') DEFAULT 'available',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$pdo->exec("
CREATE TABLE IF NOT EXISTS reservations (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    room_id          INT,
    guest_name       VARCHAR(100) NOT NULL,
    email            VARCHAR(100) NOT NULL,
    phone            VARCHAR(20)  NOT NULL,
    check_in         DATE NOT NULL,
    check_out        DATE NOT NULL,
    guests           INT NOT NULL DEFAULT 1,
    special_requests TEXT,
    status           ENUM('pending','confirmed','cancelled') DEFAULT 'pending',
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL
)");

$pdo->exec("
CREATE TABLE IF NOT EXISTS contacts (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL,
    subject    VARCHAR(200) NOT NULL,
    message    TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Admin user
$stmt = $pdo->prepare("SELECT id FROM admins WHERE username = 'admin'");
$stmt->execute();
if (!$stmt->fetch()) {
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO admins (username, password) VALUES ('admin', ?)")->execute([$hash]);
}

// Sample rooms
$stmt = $pdo->prepare("SELECT COUNT(*) FROM rooms");
$stmt->execute();
if ($stmt->fetchColumn() == 0) {
    $rooms = [
        ['Ocean View Standard',   'Standard',     120.00, 2, 'A comfortable standard room with stunning ocean views. Features a king-size bed, modern bathroom, and all essential amenities.',
         'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80'],
        ['Garden Deluxe Room',    'Deluxe',       220.00, 2, 'Elegant deluxe room surrounded by lush garden views. Includes a sitting area, premium bedding, and a luxurious en-suite bathroom with soaking tub.',
         'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80'],
        ['Azure Grand Suite',     'Suite',        450.00, 4, 'Our signature suite featuring panoramic sea views, a separate living room, dining area, and a private terrace. Experience the pinnacle of luxury.',
         'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80'],
        ['Presidential Suite',   'Presidential', 950.00, 6, 'The ultimate luxury experience. Two bedrooms, full kitchen, private pool, butler service, and 360-degree views of the coastline.',
         'https://images.unsplash.com/photo-1549294413-26f195200c16?w=800&q=80'],
        ['Cozy Standard Room',   'Standard',      95.00, 1, 'Perfect for solo travelers — offers comfort and value. Includes a queen bed, work desk, and all modern conveniences.',
         'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&q=80'],
        ['Family Deluxe Suite',  'Deluxe',       350.00, 5, 'Spacious family accommodation with two connected bedrooms, a play area for children, and family-friendly amenities.',
         'https://images.unsplash.com/photo-1615874959474-d609969a20ed?w=800&q=80'],
    ];
    $ins = $pdo->prepare("INSERT INTO rooms (name, type, price, capacity, description, image) VALUES (?,?,?,?,?,?)");
    foreach ($rooms as $r) $ins->execute($r);
}

echo "
<!DOCTYPE html><html><head><title>Setup</title>
<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css'>
</head><body class='bg-light'>
<div class='container py-5'>
  <div class='alert alert-success shadow-sm'>
    <h4>&#10003; Setup complete!</h4>
    <p class='mb-1'>Database <strong>hotel_reservation</strong> and all tables created.</p>
    <p class='mb-1'>Admin login &mdash; <strong>username:</strong> admin &nbsp;|&nbsp; <strong>password:</strong> admin123</p>
    <p class='mb-0 text-danger'><strong>Delete this file (setup.php) after use.</strong></p>
  </div>
  <a href='index.php' class='btn btn-primary'>Go to Website</a>
  <a href='index.php?page=admin' class='btn btn-secondary ms-2'>Go to Admin Panel</a>
</div></body></html>
";

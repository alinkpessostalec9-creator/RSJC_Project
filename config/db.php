<?php
// config/db.php
// Renseigne tes infos DB ici
$DB_HOST = 'localhost';
$DB_NAME = 'rsjc_db';
$DB_USER = 'root';
//$DB_PASS = 'root_password';
$DB_PASS = '';   // <<< mot de passe vide pour XAMPP
// DSN & options PDO
$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // Si la DB n'existe pas, on propose de la créer automatiquement (optionnel)
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Créer les tables si elles n'existent pas
$pdo->exec("
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    email VARCHAR(200) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','author') DEFAULT 'author',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$pdo->exec("
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(500) NOT NULL,
    author_name VARCHAR(200) NOT NULL,
    coauthors VARCHAR(500) NULL,
    abstract TEXT NOT NULL,
    pdf_path VARCHAR(1000) NOT NULL,
    status ENUM('pending','approved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

// Créer un admin par défaut si pas d'admin
$stmt = $pdo->query("SELECT COUNT(*) as c FROM users WHERE role='admin'");
$row = $stmt->fetch();
if($row['c'] == 0){
    $defaultPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?,?,?,?)");
    $stmt->execute(['ALINKPESSO Stalec','alinkpessostalec9@gmail.com',$defaultPassword,'admin']);
}

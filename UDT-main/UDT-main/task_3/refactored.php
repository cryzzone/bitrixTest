<?php

class Logger {
    private $logFile;
    
    public function __construct($logFile = 'app.log') {
        $this->logFile = $logFile;
    }
    
    public function log($message) {
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents($this->logFile, "[$timestamp] $message\n", FILE_APPEND);
    }
}

class Database {
    private $pdo;
    private $logger;
    
    public function __construct($dsn, $username = null, $password = null, Logger $logger = null) {
        $this->logger = $logger ?: new Logger();
        
        try {
            $this->pdo = new PDO($dsn, $username, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->logger->log("Database connection established");
        } catch (PDOException $e) {
            $this->logger->log("Database connection failed: " . $e->getMessage());
            throw $e;
        }
    }
    
    public function getProducts() {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM product");
            $stmt->execute();
            $this->logger->log("Products retrieved successfully");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->logger->log("Error retrieving products: " . $e->getMessage());
            throw $e;
        }
    }
}

try {
    $logger = new Logger();
    $db = new Database('mysql:host=localhost;dbname=test_db;charset=utf8', 'root', '', $logger);
    $products = $db->getProducts();
    
    foreach ($products as $product) {
        echo $product['name'] . "\n";
    }
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage();
}
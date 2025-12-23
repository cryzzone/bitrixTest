<?php

try {
    $pdo = new PDO('mysql:host=localhost;dbname=test_db;charset=utf8', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS product (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        art VARCHAR(255) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        quantity INT NOT NULL,
        UNIQUE KEY unique_product (name, art)
    )");
    
    $csvFile = fopen(__DIR__ . '/product.csv', 'r');
    
    if (!$csvFile) {
        throw new Exception("Не удалось открыть файл product.csv");
    }
    fgetcsv($csvFile, 1000, ';');
    
    $insertStmt = $pdo->prepare("INSERT IGNORE INTO product (name, art, price, quantity) VALUES (?, ?, ?, ?)");
    $updateStmt = $pdo->prepare("UPDATE product SET price = ?, quantity = ? WHERE name = ? AND art = ?");
    
    $added = 0;
    $updated = 0;
    
    while (($row = fgetcsv($csvFile, 1000, ';')) !== FALSE) {
        $name = trim($row[0]);
        $art = trim($row[1]);
        $price = floatval($row[2]);
        $quantity = intval($row[3]);
        
        echo "Обрабатываю: $name | $art | $price | $quantity\n";
        
        $insertStmt->execute([$name, $art, $price, $quantity]);
        
        if ($insertStmt->rowCount() > 0) {
            $added++;
            echo "Добавлена новая запись\n";
        } else {
            $updateStmt->execute([$price, $quantity, $name, $art]);
            if ($updateStmt->rowCount() > 0) {
                $updated++;
                echo "Обновлена существующая запись\n";
            } else {
                echo "Запись не изменилась\n";
            }
        }
    }
    
    fclose($csvFile);
    
    echo "Добавлено записей: $added\n";
    echo "Обновлено записей: $updated\n";
    
} catch (PDOException $e) {
    echo "Ошибка: " . $e->getMessage();
}
<?php
$db = new mysqli('localhost', 'root', '', 'test_db');
if (!$db) { die('Ошибка'); }
$result = $db->query("SELECT * FROM product");
while ($row = $result->fetch_assoc()) {
    echo $row['name'];
}
<?php

$jsonData = file_get_contents(__DIR__ . '/mock_data.json');
$data = json_decode($jsonData, true);

echo "Пользователи:\n";
echo "ID\tИмя\t\t\tEmail\n";
echo "-------------------------------------------\n";
foreach ($data['users'] as $user) {
    echo $user['ID'] . "\t" . $user['NAME'] . "\t" . $user['EMAIL'] . "\n";
}

echo "\nСделки со статусом WON или LOSE:\n";
echo "ID\tНазвание\t\tСтатус\t\tСумма\n";
echo "-------------------------------------------\n";
foreach ($data['deals'] as $deal) {
    if ($deal['STATUS'] === 'WON' || $deal['STATUS'] === 'LOSE') {
        echo $deal['ID'] . "\t" . $deal['TITLE'] . "\t\t" . $deal['STATUS'] . "\t\t" . $deal['AMOUNT'] . "\n";
    }
}
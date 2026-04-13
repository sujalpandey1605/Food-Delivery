<?php
try {
    $db = new PDO('mysql:host=127.0.0.1;port=3306;dbname=food_delivery', 'root', '');
    $stmt = $db->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables in food_delivery (".count($tables)."):\n";
    if(count($tables) < 10) {
        foreach($tables as $t) echo "- $t\n";
    } else {
        echo "Too many to list, but DB is populated!\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}

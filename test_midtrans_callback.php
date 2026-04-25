<?php
require __DIR__ . '/vendor/autoload.php';

// Test callback endpoint
echo "=== MIDTRANS CALLBACK TEST ===\n";
echo "GET Parameters:\n";
print_r($_GET);
echo "\nPOST Parameters:\n";
print_r($_POST);
echo "\nHeaders:\n";
foreach (getallheaders() as $name => $value) {
    echo "$name: $value\n";
}
echo "=== END TEST ===\n";
?>

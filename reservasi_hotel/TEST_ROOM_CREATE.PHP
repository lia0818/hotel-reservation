<?php
require_once "config.php";
require_once "Room.php";

echo "<h3>Testing Room Creation</h3>";

$room = new Room();

// Test data sederhana
$test_data = [
    'room_number' => '999',
    'room_type' => 'standard', 
    'price_per_night' => 250000,
    'capacity' => 2,
    'status' => 'available',
    'description' => 'Test room',
    'image' => ''
];

echo "Test Data: ";
print_r($test_data);
echo "<br>";

// Test create method
$result = $room->create(
    $test_data['room_number'],
    $test_data['room_type'],
    $test_data['price_per_night'], 
    $test_data['capacity'],
    $test_data['status'],
    $test_data['description'],
    $test_data['image']
);

echo "Result: " . ($result ? "SUCCESS" : "FAILED") . "<br>";

// Cek jika ada error di database
if (!$result) {
    $database = new Database();
    $conn = $database->getConnection();
    echo "Last Error: " . $conn->error . "<br>";
}
?>
<?php
// Simple test script to verify database connection and basic functionality
define('BASEPATH', dirname(__FILE__));

try {
    // Database configuration
    $db_config = array(
        'hostname' => 'localhost',
        'username' => 'root',
        'password' => '',
        'database' => 'sipos_db',
        'dbdriver' => 'mysqli'
    );

    // Connect to database
    $conn = new mysqli($db_config['hostname'], $db_config['username'], $db_config['password'], $db_config['database']);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    echo "Database connection successful!\n\n";

    // Test queries
    $tables = array('users', 'master_tahap_proses', 'master_jenis_berkas', 'berkas_perkara', 'tracking_riwayat');

    foreach ($tables as $table) {
        $result = $conn->query("SELECT COUNT(*) as count FROM $table");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "Table '$table': " . $row['count'] . " records\n";
        } else {
            echo "Table '$table': Error - " . $conn->error . "\n";
        }
    }

    // Test admin user
    $result = $conn->query("SELECT * FROM users WHERE username = 'admin'");
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "\nAdmin user found:\n";
        echo "- Username: " . $user['username'] . "\n";
        echo "- Name: " . $user['nama_lengkap'] . "\n";
        echo "- Role: " . $user['role'] . "\n";
    } else {
        echo "\nAdmin user not found!\n";
    }

    $conn->close();
    echo "\nTest completed successfully!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

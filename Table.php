<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "college2";   // make sure this database already exists

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// SQL to create table
$sql = "CREATE TABLE voting (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voter_name VARCHAR(100),
    voter_id VARCHAR(50),
    age INT,
    gender VARCHAR(10),
    location VARCHAR(100),
    candidate VARCHAR(50),
    reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Execute query
if (mysqli_query($conn, $sql)) {
    echo "Table 'voting' created successfully";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>

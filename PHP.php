<?php

        // servername => localhost
        // username => root
        // password => empty
        // database name => student1
        $conn = mysqli_connect("localhost", "root", "","",3306);
        
        // Check connection
        if($conn == false){
            die("ERROR: Could not connect. " 
                . mysqli_connect_error());
        }
       $sql = "CREATE DATABASE online_voting_system";

// Execute the query
if (mysqli_query($conn, $sql)) {
    echo "Database created successfully!";
} else {
    echo "ERROR: Could not create database. " . mysqli_error($conn);
}

//  Close connection
mysqli_close($conn);
?>
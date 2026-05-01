<?php

if($_SERVER['SERVER_NAME'] == "localhost"){
    // LOCAL (XAMPP)
    $conn = new mysqli("localhost", "root", "", "mizu");
} else {
    // LIVE (InfinityFree)
    $conn = new mysqli("sql311.infinityfree.com", "if0_41774773", "xCkf3HpOYe6sj5", "if0_41774773_db_mizu");
}

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

?>
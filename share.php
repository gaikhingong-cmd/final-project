<?php
include "db.php";

if(isset($_GET['code'])){
    $code = $_GET['code'];

    $stmt = $conn->prepare("SELECT * FROM files WHERE share_code=?");
    $stmt->bind_param("s",$code);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $file = $result->fetch_assoc();
        $filepath = "uploads/".$file['user_id']."/".$file['filename'];

        if(file_exists($filepath)){
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="'.basename($filepath).'"');
            header('Content-Length: '.filesize($filepath));
            readfile($filepath);
            exit();
        }else{
            die("File not found.");
        }
    }else{
        die("Invalid or expired share link.");
    }
}else{
    die("No share code provided.");
}
?>
<?php
include "sessions.php";
include "db.php";

$user_id = $_SESSION['user_id'];

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM files WHERE id=? AND user_id=?");
    $stmt->bind_param("ii",$id,$user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows>0){
        $file = $result->fetch_assoc();
        $filepath = "uploads/".$user_id."/".$file['filename'];

        if(file_exists($filepath)){
            unlink($filepath); // delete file
        }

        // remove from database
        $stmt_del = $conn->prepare("DELETE FROM files WHERE id=? AND user_id=?");
        $stmt_del->bind_param("ii",$id,$user_id);
        $stmt_del->execute();

        header("Location: index.php");
        exit();
    }else{
        die("File not found or unauthorized.");
    }
}else{
    die("No file specified.");
}
?>
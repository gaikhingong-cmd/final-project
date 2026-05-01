<?php
include "sessions.php";
include "db.php";

$user_id = $_SESSION['user_id'];

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    // Check file belongs to user
    $stmt = $conn->prepare("SELECT * FROM files WHERE id=? AND user_id=?");
    $stmt->bind_param("ii",$id,$user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $share_code = bin2hex(random_bytes(8)); // 16-char code
        $stmt_update = $conn->prepare("UPDATE files SET share_code=? WHERE id=?");
        $stmt_update->bind_param("si",$share_code,$id);
        $stmt_update->execute();

        // Show share link
        $link = "http://localhost/Mizu/share.php?code=".$share_code;
        echo "Share link generated: <a href='$link'>$link</a>";
        echo "<br><a href='index.php'>Back to Dashboard</a>";
    }else{
        die("File not found or unauthorized.");
    }
}else{
    die("No file specified.");
}
?>
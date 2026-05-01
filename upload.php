<?php
include "sessions.php";
include "db.php";

$user_id = $_SESSION['user_id'];

// Check if file is uploaded
if(isset($_FILES['file']) && $_FILES['file']['error'] == 0){

    $file = $_FILES['file'];
    $filename = basename($file['name']);
    $filesize = $file['size'];
    $tmpname = $file['tmp_name'];

    // 📏 File size limit (20MB)
    $maxFileSize = 20 * 1024 * 1024;
    if($filesize > $maxFileSize){
        die("File too large. Max 20MB allowed.");
    }

    // 📁 Allowed extensions (PPTX added)
    $allowed_ext = ['jpg','jpeg','png','pdf','docx','pptx','txt','zip'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
        die("File type not allowed.");
    }

    // 🔐 MIME type validation (REAL content check)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $tmpname);
    finfo_close($finfo);

    $allowed_mime = [
        'image/jpeg',
        'image/png',
        'application/pdf',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation', // ✅ PPTX
        'text/plain',
        'application/zip'
    ];

    if (!in_array($mime, $allowed_mime)) {
        die("Invalid file content.");
    }

    // 🚫 Block dangerous files
    if (preg_match("/\.(php|exe|js|sh)$/i", $filename)) {
        die("Dangerous file detected.");
    }

    // 📂 Create user folder if not exists
    $user_folder = "uploads/" . $user_id;
    if(!is_dir($user_folder)){
        mkdir($user_folder, 0777, true);
    }

    // 🔄 Generate unique filename (important)
    $new_name = uniqid("file_", true) . "." . $ext;
    $target = $user_folder . "/" . $new_name;

    // 🚀 Upload file
    if(move_uploaded_file($tmpname, $target)){

        // 💾 Save to database
        $stmt = $conn->prepare("INSERT INTO files (filename,size,user_id) VALUES (?,?,?)");
        $stmt->bind_param("sii", $new_name, $filesize, $user_id);
        $stmt->execute();

        header("Location: index.php");
        exit();

    } else {
        die("Error uploading file.");
    }

} else {
    die("No file selected.");
}
?>
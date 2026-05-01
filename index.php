<?php
include "sessions.php";
include "db.php";

$user_id = $_SESSION['user_id'];

// STORAGE CALCULATION
$storage_query = mysqli_query($conn,"SELECT SUM(size) as total FROM files WHERE user_id='$user_id'");
$storage = mysqli_fetch_assoc($storage_query);

$used_space = isset($storage['total']) ? (int)$storage['total'] : 0;
$max_space = 100 * 1024 * 1024;
$used_mb = round($used_space / 1024 / 1024, 2);
$max_mb = round($max_space / 1024 / 1024, 2);
$percent = ($max_space > 0) ? ($used_space / $max_space) * 100 : 0;

// Sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : "upload_date DESC";

function fileIcon($filename){
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    switch($ext){
        case "pdf": return "📄"; 
        case "jpg": case "jpeg": case "png": case "gif": return "🖼️"; 
        case "doc": case "docx": return "📃"; 
        case "txt": return "📝"; 
        case "zip": case "rar": return "🗜️"; 
        default: return "📁"; 
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Mizu Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
img:hover { transform: scale(1.5); transition: 0.3s; cursor:pointer; }
</style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-3">
<h3 class="text-white">☁ Mizu</h3>
<div>
<span class="text-white me-3"><?php echo $_SESSION['username']; ?></span>
<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>
</nav>

<div class="container mt-5">

<!-- Storage -->
<div class="card p-4 mb-4">
<h5>Storage Usage</h5>
<div class="progress mt-3">
<div class="progress-bar bg-success" style="width: <?php echo $percent; ?>%">
<?php echo round($percent,1)."% • ".$used_mb." / ".$max_mb." MB"; ?>
</div>
</div>
</div>

<!-- Upload -->
<div class="card p-4 mb-4">
<h4>Upload File</h4>
<input type="file" id="fileElem" class="form-control">
<button class="btn btn-primary mt-3" id="uploadBtn">Upload</button>
</div>

<!-- File List -->
<div class="card p-4">

<!-- Search + Sort -->
<div class="d-flex justify-content-between align-items-center flex-wrap">
<h4>Uploaded Files</h4>

<form method="GET" class="d-flex">
<input type="text" name="search" class="form-control me-2"
placeholder="Search..."
value="<?php echo $_GET['search'] ?? ''; ?>">
<button class="btn btn-primary">Search</button>
</form>
</div>

<div class="mt-2">
<a href="index.php" class="btn btn-secondary btn-sm">Clear</a>

<a href="?sort=filename ASC" class="btn btn-outline-light btn-sm">Name ↑</a>
<a href="?sort=filename DESC" class="btn btn-outline-light btn-sm">Name ↓</a>
<a href="?sort=size ASC" class="btn btn-outline-light btn-sm">Size ↑</a>
<a href="?sort=size DESC" class="btn btn-outline-light btn-sm">Size ↓</a>
<a href="?sort=upload_date DESC" class="btn btn-outline-light btn-sm">Newest</a>
</div>

<table class="table mt-3 text-center align-middle">
<tr>
<th>Name</th>
<th>Preview</th>
<th>Size</th>
<th>Download</th>
<th>Delete</th>
</tr>

<?php
$query = "SELECT * FROM files WHERE user_id=?";

$params = [$user_id];
$types = "i";

if(!empty($_GET['search'])){
$query .= " AND filename LIKE ?";
$params[] = "%".$_GET['search']."%";
$types .= "s";
}

$query .= " ORDER BY $sort";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
while($row = $result->fetch_assoc()){
$file = "uploads/".$row['filename'];
$ext = strtolower(pathinfo($row['filename'], PATHINFO_EXTENSION));

echo "<tr>";
echo "<td>".fileIcon($row['filename'])." ".$row['filename']."</td>";

echo "<td>";
if(in_array($ext,['jpg','jpeg','png','gif'])){
echo "<img src='$file' width='60' onclick=\"openModal('$file')\">";
}elseif($ext=='pdf'){
echo "<a href='$file' target='_blank' class='btn btn-danger btn-sm'>PDF</a>";
}else{
echo "No Preview";
}
echo "</td>";

echo "<td>".round($row['size']/1024,2)." KB</td>";

echo "<td><a href='download.php?id=".$row['id']."' class='btn btn-success btn-sm'>Download</a></td>";

echo "<td><a href='delete.php?id=".$row['id']."' class='btn btn-danger btn-sm'>Delete</a></td>";

echo "</tr>";
}
}else{
echo "<tr><td colspan='5'>No files found</td></tr>";
}
?>

</table>
</div>
</div>

<!-- MODAL -->
<div class="modal fade" id="imageModal" tabindex="-1">
<div class="modal-dialog modal-dialog-centered modal-lg">
<div class="modal-content bg-dark">
<div class="modal-body text-center">
<img id="modalImg" style="width:100%;">
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function openModal(src){
document.getElementById('modalImg').src = src;
new bootstrap.Modal(document.getElementById('imageModal')).show();
}

document.getElementById('uploadBtn').onclick = function(){
let file = document.getElementById('fileElem').files[0];
if(!file){ alert("Select file"); return; }

let formData = new FormData();
formData.append("file", file);

fetch("upload.php",{method:"POST",body:formData})
.then(()=>location.reload());
};
</script>

</body>
</html>
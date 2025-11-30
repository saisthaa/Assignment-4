<?php
$errors = [];
$name = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['username']);
    $file = $_FILES['photo'];
    if (strlen($name) < 3) {
        $errors[] = "Name must be at least 3 characters.";
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "File upload error.";
    }

    $allowed = ['image/jpeg','image/png','image/gif'];
    if (!in_array($file['type'], $allowed)) {
        $errors[] = "Invalid file type.";
    }

    if ($file['size'] > 2*1024*1024) {
        $errors[] = "File exceeds 2MB limit.";
    }

    if (empty($errors)) {
        if (!is_dir("uploads")) mkdir("uploads");
        $path = "uploads/" . basename($file['name']);
        move_uploaded_file($file['tmp_name'], $path);
        echo "<h2>Profile Picture Uploaded Successfully!</h2>";
        echo "User Name: $name<br>";
        echo "File Name: {$file['name']}<br>";
        echo "File Size: " . round($file['size']/1024/1024,2) . " MB<br>";
        echo "File Type: {$file['type']}<br>";
        echo "Saved Location: $path<br><br>";

        echo "<img src='$path' width='200'><br>";
        exit;
    }
}
?>
<h2>Upload Profile Picture</h2>
<?php
if ($errors) {
    echo "<ul style='color:red'>";
    foreach ($errors as $e) echo "<li>$e</li>";
    echo "</ul>";
}
?>
<form method="POST" enctype="multipart/form-data">

User Name:
<input type="text" name="username" value="<?= htmlspecialchars($name) ?>"><br><br>

Profile Picture:
<input type="file" name="photo"><br><br>
<button type="submit">Upload</button>
</form>
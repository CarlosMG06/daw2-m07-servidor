<!DOCTYPE html>
<html>
<body>

<form action="upload.php" method="post" enctype="multipart/form-data">
    Select image to upload:
    <input type="file" name="fileToUpload" id="fileToUpload">
    <input type="submit" value="Upload Image" name="submit">
</form>

<h3>Imatges carregades:</h3>
<?php
$files = scandir("uploads/",SCANDIR_SORT_ASCENDING);
    foreach ($files as $file) {
        echo "<img src='uploads/$file' alt='$file' />";
    }
?>

</body>
</html>
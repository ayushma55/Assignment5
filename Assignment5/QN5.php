<?php 
class FileUploadException extends Exception {} 
if ($_SERVER['REQUEST_METHOD'] == 'POST') { 
    try { 
        if (!isset($_FILES['uploaded_file'])) { 
            throw new FileUploadException("No file was uploaded."); 
        } 
        $file = $_FILES['uploaded_file']; 
        if ($file['error'] !== UPLOAD_ERR_OK) { 
            throw new FileUploadException("File upload error code: " . $file['error']); 
        } 
        $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf']; 
        if (!in_array($file['type'], $allowedTypes)) { 
            throw new FileUploadException("Invalid file type. Only JPG, PNG, and PDF files are 
allowed."); 
        } 
        $uploadDir = 'uploads/'; 
        if (!is_dir($uploadDir)) { 
            mkdir($uploadDir, 0777, true); 
        } 
        $destination = $uploadDir . basename($file['name']); 
        if (!move_uploaded_file($file['tmp_name'], $destination)) { 
            throw new FileUploadException("Failed to move uploaded file."); 
        } 
        echo "File uploaded successfully to " . htmlspecialchars($destination); 
    } catch (FileUploadException $e) { 
        echo "Error: " . htmlspecialchars($e->getMessage()); 
    } finally { 
        echo "<br>Upload process completed."; 
    } 
} 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>File Upload with Try-Catch</title> 
    <style> 
        body { font-family: Arial, sans-serif; margin: 20px; } 
        form { margin-bottom: 20px; } 
    </style> 
</head> 
<body> 
    <h1>Upload a File</h1> 
    <form method="POST" action="" enctype="multipart/form-data"> 
        <input type="file" name="uploaded_file" required> 
        <input type="submit" value="Upload"> 
    </form> 
</body> 
</html>
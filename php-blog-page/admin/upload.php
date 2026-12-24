<?php
/**
 * upload.php - File Upload Handler
 * 
 * Handles image file uploads for blog articles.
 * Validates file type, size, and dimensions.
 * Stores uploaded images in the images/ directory.
 */
include_once "./includes/connection.php";
include_once "./includes/helpers.php";

/**
 * Upload and validate image files
 * 
 * @return string File path on success, error message on failure
 */
function uploadFiles() {

// Directory where images will be stored
$target_dir = "../images/";
$uploadOk = 0;

if(isset($_POST["submit"])) {
    // Validate file is a real image using helper function
    if (!is_valid_image_file($_FILES["fileToUpload"]["tmp_name"], $_FILES["fileToUpload"]["name"])) {
        return "File is not a valid image (JPG, JPEG, PNG, GIF only).";
    }

    // Check file size (max 5MB)
    if ($_FILES["fileToUpload"]["size"] > 5000000) {
        return "Sorry, your file is too large.";
    }

    // Generate unique filename using helper function
    $unique_filename = generate_unique_filename($_FILES["fileToUpload"]["name"]);
    $target_file = $target_dir . $unique_filename;

    // Attempt to move uploaded file to target directory
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        return $target_file;
    } else {
        return "Sorry, there was an error uploading your file.";
    }
}
}
?>

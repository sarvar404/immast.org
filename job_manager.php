<?php
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");

// File upload handling
if (isset($_FILES['txt_job_pdf']) && $_FILES['txt_job_pdf']['error'] == 0) {
    $upload_dir = '/var/www/clients/client0/web1/web/uploaded_files/jobs/';
    $file_name = basename($_FILES['txt_job_pdf']['name']);
    $target_file = $upload_dir . $file_name;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Allowed file types
    $allowed_types = ['pdf'];
    
    if (in_array($file_type, $allowed_types)) {
        if (move_uploaded_file($_FILES['txt_job_pdf']['tmp_name'], $target_file)) {
            // Insert the job PDF into the database
            $job_id = $_POST['job_id']; // Get job ID from the form
            $sql = "UPDATE jobs SET job_pdf = '$target_file' WHERE job_id = $job_id";
            if (mysqli_query($conn, $sql)) {
                echo "Job PDF uploaded successfully!";
            } else {
                echo "Error uploading job PDF: " . mysqli_error($conn);
            }
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    } else {
        echo "Invalid file type. Only PDF files are allowed.";
    }
}
?>

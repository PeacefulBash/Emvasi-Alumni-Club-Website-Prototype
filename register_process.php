<?php
include('dbConfig.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs to avoid errors or SQL injection
    $student_ID = isset($_POST['student_ID']) ? mysqli_real_escape_string($conn, trim($_POST['student_ID'])) : NULL;
    $current_title = isset($_POST['current_title']) ? mysqli_real_escape_string($conn, trim($_POST['current_title'])) : NULL;
    $institution = isset($_POST['institution']) ? mysqli_real_escape_string($conn, trim($_POST['institution'])) : NULL;
    $highest_education_level = isset($_POST['highest_education_level']) ? mysqli_real_escape_string($conn, trim($_POST['highest_education_level'])) : NULL;
    $date_of_birth = isset($_POST['date_of_birth']) ? $_POST['date_of_birth'] : NULL;
    $name = isset($_POST['name']) ? mysqli_real_escape_string($conn, trim($_POST['name'])) : NULL;
    $surname = isset($_POST['surname']) ? mysqli_real_escape_string($conn, trim($_POST['surname'])) : NULL;
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, trim($_POST['email'])) : NULL;
    $phone = isset($_POST['phone']) ? mysqli_real_escape_string($conn, trim($_POST['phone'])) : NULL;
    $campus = isset($_POST['campus']) ? mysqli_real_escape_string($conn, trim($_POST['campus'])) : NULL;
    $graduation_year = isset($_POST['graduation_year']) ? intval($_POST['graduation_year']) : NULL;
    $faculty_associated_with = isset($_POST['faculty_associated_with']) ? mysqli_real_escape_string($conn, trim($_POST['faculty_associated_with'])) : NULL;
    $referred_by = isset($_POST['ref_code']) ? mysqli_real_escape_string($conn, trim($_POST['ref_code'])) : NULL;

    // Insert into database
    $sql = "INSERT INTO alumni (student_ID, current_title, institution, highest_education_level, date_of_birth, name, surname, email, phone, campus, graduation_year, faculty_associated_with, referred_by) 
            VALUES ('$student_ID', '$current_title', '$institution', '$highest_education_level', '$date_of_birth', '$name', '$surname', '$email', '$phone', '$campus', '$graduation_year', '$faculty_associated_with', '$referred_by')";

    if ($conn->query($sql) === TRUE) {
        // Update affiliate count if applicable
        if (!empty($referred_by)) {
            $update = "UPDATE affiliates SET registered = registered + 1 WHERE affiliate_code = '$referred_by'";
            $conn->query($update);
        }
        // Redirect to thank you page
        header("Location: thank_you.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<?php
include 'config.php';

// Sanitize and validate inputs
$emp_id = isset($_POST['up_emp_id']) ? (int)$_POST['up_emp_id'] : 0;
$name = isset($_POST['up_name']) ? trim($_POST['up_name']) : '';
$age = isset($_POST['up_age']) ? trim($_POST['up_age']) : '';
$dept = isset($_POST['up_dept']) ? trim($_POST['up_dept']) : '';
$dob = isset($_POST['up_dob']) ? trim($_POST['up_dob']) : '';
$gender = isset($_POST['up_gender']) ? trim($_POST['up_gender']) : '';
$pics_to_delete = isset($_POST['pics_to_delete']) ? $_POST['pics_to_delete'] : [];

// Server-side validation
if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
    echo "Error: Name should only contain letters and spaces.";
    exit;
}
if (!empty($age) && !filter_var($age, FILTER_VALIDATE_INT)) {
    echo "Error: Age must be a number.";
    exit;
}
if (!empty($dept) && !preg_match("/^[a-zA-Z ]*$/", $dept)) {
    echo "Error: Department should only contain letters and spaces.";
    exit;
}
// New validation for date of birth
if (!empty($dob) && !preg_match("/^\d{4}-\d{2}-\d{2}$/", $dob)) {
    echo "Error: Date of birth must be in YYYY-MM-DD format.";
    exit;
}

// Retrieve existing picture filenames from the database
$stmt_select = mysqli_prepare($conn, "SELECT picture FROM employess WHERE emp_id = ?");
mysqli_stmt_bind_param($stmt_select, "i", $emp_id);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);
$current_pic_string = '';
if ($row = mysqli_fetch_assoc($result)) {
    $current_pic_string = $row['picture'];
}
mysqli_stmt_close($stmt_select);

$current_pics = !empty($current_pic_string) ? explode(',', $current_pic_string) : [];
$new_pic_filenames = [];
$allowed_extensions = ['jpg', 'jpeg', 'png'];

// Handle old file deletions
if (!empty($pics_to_delete)) {
    foreach ($pics_to_delete as $pic_to_remove) {
        $file_path = 'uploads/' . trim($pic_to_remove);
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    // Remove the deleted pictures from the existing list
    $current_pics = array_diff($current_pics, $pics_to_delete);
}

// Handle new file uploads
if (!empty($_FILES['up_pic']['name'][0])) {
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    foreach ($_FILES['up_pic']['name'] as $key => $filename) {
        $file_tmp = $_FILES['up_pic']['tmp_name'][$key];
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_extensions)) {
            $unique_name = uniqid() . '.' . $file_ext;
            $upload_path = $upload_dir . $unique_name;

            if (move_uploaded_file($file_tmp, $upload_path)) {
                $new_pic_filenames[] = $unique_name;
            }
        }
    }
}

// Combine and clean up the picture list
$all_pictures_arr = array_merge($current_pics, $new_pic_filenames);
$pictures_to_save = implode(',', array_filter($all_pictures_arr));

// Update the database using a prepared statement
$query = "UPDATE employess SET name = ?, age = ?, date_of_birth = ?, gender=?, department = ?, picture = ? WHERE emp_id = ?";
$stmt = mysqli_prepare($conn, $query);

// Corrected bind_param: s (name), i (age), s (dept), s (dob), s (picture), i (emp_id)
$age_to_save = !empty($age) ? (int)$age : null;

// Correct way to bind parameters
mysqli_stmt_bind_param($stmt, 'sissssi', $name, $age_to_save, $dob, $gender, $dept, $pictures_to_save, $emp_id);

if (mysqli_stmt_execute($stmt)) {
    echo "Employee updated successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
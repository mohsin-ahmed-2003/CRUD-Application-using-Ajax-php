<?php
include 'config.php';

//  data  submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $emp_id = isset($_POST['emp_id']) ? trim($_POST['emp_id']) : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $age = isset($_POST['age']) ? trim($_POST['age']) : '';
    $dept = isset($_POST['dept']) ? trim($_POST['dept']) : '';
    $gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
    $dob = isset($_POST['dob']) ? trim($_POST['dob']) : '';

    // Server-side validation
    if (!filter_var($emp_id, FILTER_VALIDATE_INT)) {
        echo "Error: Employee ID must be a valid number.";
        exit;
    }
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

    $pic_filenames = [];
    $allowed_extensions = ['jpg', 'jpeg', 'png'];

    if (!empty($_FILES['pic']['name'][0])) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        foreach ($_FILES['pic']['name'] as $key => $filename) {
            $file_tmp = $_FILES['pic']['tmp_name'][$key];
            $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (in_array($file_ext, $allowed_extensions)) {
                $unique_name = uniqid() . '.' . $file_ext;  //generate unique code
                $upload_path = $upload_dir . $unique_name;

                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $pic_filenames[] = $unique_name;
                }
            }
        }
    }
    $pictures_string = implode(',', $pic_filenames); //convert to str with ,

    $query = "INSERT INTO employess (emp_id, name, age, date_of_birth, gender, department, picture) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        $age = empty($age) ? null : (int)$age;
        mysqli_stmt_bind_param($stmt, "issssss", $emp_id, $name, $age, $dob, $gender, $dept, $pictures_string);
        if (mysqli_stmt_execute($stmt)) {
            echo "Employee added successfully!";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Error preparing statement: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
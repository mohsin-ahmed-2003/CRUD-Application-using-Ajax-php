<?php
include 'config.php';
if (isset($_POST['id'])) {
    $emp_id = (int)$_POST['id'];

    // picture names to delete
    $query_select = "SELECT picture FROM employess WHERE emp_id = ?";
    $stmt_select = mysqli_prepare($conn, $query_select);
    mysqli_stmt_bind_param($stmt_select, "i", $emp_id);
    mysqli_stmt_execute($stmt_select);
    $result = mysqli_stmt_get_result($stmt_select);
    $pictures_string = '';
    if ($row = mysqli_fetch_assoc($result)) {
        $pictures_string = $row['picture'];
    }
    mysqli_stmt_close($stmt_select);

    // Delete from directory
    if (!empty($pictures_string)) {
        $pic_array = explode(',', $pictures_string);
        foreach ($pic_array as $pic_name) {
            $file_path = 'uploads/' . trim($pic_name);
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
    }

    // delete database record
    $sql = "DELETE FROM employess WHERE emp_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $emp_id);
    if (mysqli_stmt_execute($stmt)) {
        echo "Record deleted successfully!";
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
} else {
    echo "No ID provided.";
}

mysqli_close($conn);
?>
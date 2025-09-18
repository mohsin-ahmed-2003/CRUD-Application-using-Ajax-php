<?php
include 'config.php';

$query = 'SELECT * FROM employess';
$result = mysqli_query($conn, $query);
$table_rows = '';

while ($row = mysqli_fetch_array($result)) {
    $emp_id = htmlspecialchars($row['emp_id']);
    $name = htmlspecialchars($row['name']);
    $age = htmlspecialchars($row['age']);
    $dob = htmlspecialchars($row['date_of_birth']);
    $gender = htmlspecialchars($row['gender']);
    $dept = htmlspecialchars($row['department']);
    $pic = htmlspecialchars($row['picture']);

    $table_rows .= "<tr>";
    $table_rows .= "<td><input type='checkbox' class='status-checkbox'></td>";
    $table_rows .= "<td>{$emp_id}</td>";
    $table_rows .= "<td>{$name}</td>";
    $table_rows .= "<td>{$age}</td>";
    $table_rows .= "<td data-dob='{$dob}'>{$dob}</td>";
    $table_rows .= "<td>{$dept}</td>";
    $table_rows .= "<td data-gender='{$gender}'>{$gender}</td>";
    $table_rows .= "<td>";
    if (!empty($pic)) {
        $pic_array = explode(',', $pic);
        foreach ($pic_array as $pic_name) {
            $pic_url = 'uploads/' . trim($pic_name);
            if (file_exists($pic_url)) {
                $table_rows .= "<img src='{$pic_url}' id='img-v' alt='{$name} picture' style='width:100px; height:auto; margin-right:5px;'/>";
            }
        }
    } else {
        $table_rows .= "No pictures available.";
    }
    $table_rows .= "</td>";
    $table_rows .= "<td>";
    $table_rows .= "<button type='button' class='edit edit-btn' data-id='{$emp_id}'>Edit</button>";
    $table_rows .= "<button type='button' id='up-b' class='del' data-id='{$emp_id}'>Delete</button>";
    $table_rows .= "</td>";
    $table_rows .= "</tr>";
}

echo $table_rows;

mysqli_close($conn);
?>
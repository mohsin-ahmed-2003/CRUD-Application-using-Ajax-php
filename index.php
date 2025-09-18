<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD APPLIACTION</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    <link rel="stylesheet" href="style.css">
    <style>

    </style>
</head>

<body>
    <h1>Employee Detail</h1>
    <table id="table" border="2px solid black" cellpadding='10px' cellspacing='0px'>
        <thead>
            <tr>
                <th>Status</th>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Date of Birth</th>
                <th>Gender</th>
                <th>Department</th>
                <th>Pictures</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="employee-table-body">
            </tbody>
    </table>
    <div id="out">
        <p>Add New Employee: <button id="add-button">Add</button></p>
    </div>

    <div id="my-modal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h3>Add New Employee</h3>
            <form id="insert" enctype="multipart/form-data">

                <label for="emp_id">Enter Id:</label>
                <input type="number" id="emp_id" name="emp_id" required><br>
                <p id="emp_id-error" class="error"></p>

                <label for="name">Enter Name:</label>
                <input type="text" id="name" name="name" required><br>
                <p id="name-error" class="error"></p>

                <label for="dob">Enter Date of Birth:</label>
                <input type="date" id="dob" name="dob" required><br>
                <p id="dob-error" class="error"></p>

                <label for="age">Calculated Age:</label>
                <input type="number" id="age" name="age" readonly><br>
                <p id="age-error" class="error"></p>

                <label for="gender">Gender:</label>
                    <div class="radio-group">
                        <label for="gender-male"><input type="radio" id="gender-male" name="gender" value="Male" required> Male</label>
                        <label for="gender-female"><input type="radio" id="gender-female" name="gender" value="Female"> Female</label>
                        <label for="gender-other"><input type="radio" id="gender-other" name="gender" value="Other"> Other</label>
                    </div>

                <label for="dept">Enter Department:</label>
                <input type="text" id="dept" name="dept"><br>
                <p id="dept-error" class="error"></p>

                <label for="pic">Select Picture(s):</label>
                <input type="file" id="pic" name="pic[]" multiple accept=".jpg, .jpeg, .png"><br>
                <p id="pic-error" class="error"></p>

                <label>New Pictures Preview:</label>
                <div id="new-pics-preview-add"></div>

                <button type="submit" id="insert-button">Add</button>
                <p id="err"></p>
            </form>
        </div>
    </div>

    <div id="update-modal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h3>Update Employee</h3>

            <form id="update" enctype="multipart/form-data">
                <label for="up_emp_id">Employee Id: </label>
                <input type="number" id="up-emp_id" name="up_emp_id" required readonly><br>

                <label for="up-name">Enter Name:</label>
                <input type="text" id="up-name" name="up_name" required><br>
                <p id="up-name-error" class="error"></p>

                <label for="up-dob">Enter Date of Birth:</label>
                <input type="date" id="up-dob" name="up_dob" required><br>
                <p id="up-dob-error" class="error"></p>

                <label for="up-age">Calculated Age:</label>
                <input type="number" id="up-age" name="up_age" readonly><br>
                <p id="up-age-error" class="error"></p>

                <label for="up-gender">Gender:</label>
                <div class="radio-group">
                    <label for="up-gender-male"><input type="radio" id="up-gender-male" name="up_gender" value="Male" required> Male</label>
                    <label for="up-gender-female"><input type="radio" id="up-gender-female" name="up_gender" value="Female"> Female</label>
                    <label for="up-gender-other"><input type="radio" id="up-gender-other" name="up_gender" value="Other"> Other</label>
                </div>

                <label for="up-dept">Enter Department:</label>
                <input type="text" id="up-dept" name="up_dept"><br>
                <p id="up-dept-error" class="error"></p>

                <label>Current Pictures:</label>
                <div id="existing-pics-container"></div>

                <label for="up-pic">Select New Picture(s):</label>
                <input type="file" id="up-pic" name="up_pic[]" multiple accept=".jpg, .jpeg, .png"><br>
                <p id="up-pic-error" class="error"></p>

                <label>New Pictures Preview:</label>
                <div id="new-pics-preview"></div>

                <button type="submit" id="update-btn">Update</button>
                <p id="err1"></p>
            </form>
        </div>
    </div>
</body>
<script src="script.js"></script>
</html>
$(document).ready(function () {
    // Function to calculate age from a date of birth
    function calculateAge(dob) {
        if (!dob) return '';
        var today = new Date();
        var birthDate = new Date(dob);
        var age = today.getFullYear() - birthDate.getFullYear();
        var m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }
        return age;
    }

    // Function to load and display employees
    function loadEmployees() {
        $.ajax({
            url: 'fetch_data.php',
            type: 'GET',
            success: function (data) {
                $('#employee-table-body').html(data);
            },
            error: function (xhr, status, error) {
                console.error("Failed to fetch employee data: " + error);
            }
        });
    }

    // Initial load of employees
    loadEmployees();

    // Show the "Add New Employee" modal
    $("#add-button").click(function () {
        $("#my-modal").show();
        $("#insert")[0].reset();
        $("#insert").validate().resetForm();
        $("#insert .error").html('');
        $('#new-pics-preview-add').empty();
    });

    // Close buttons for all modals
    $(".close-button").click(function () {
        $(".modal").hide();
        // Clear hidden inputs for deleted pics on modal close
        $('#update input[name="pics_to_delete[]"]').remove();
    });

    // Close modal on outside click
    $(window).click(function (event) {
        if ($(event.target).is(".modal")) {
            $(event.target).hide();
            // Clear hidden inputs for deleted pics on modal close
            $('#update input[name="pics_to_delete[]"]').remove();
        }
    });

    // Event listener for date of birth input in the Add modal
    $('#dob').on('change', function () {
        var dob = $(this).val();
        $('#age').val(calculateAge(dob));
    });

    // Event listener for date of birth input in the Update modal
    $('#up-dob').on('change', function () {
        var dob = $(this).val();
        $('#up-age').val(calculateAge(dob));
    });

    // Add a custom validation method for letters and spaces
    $.validator.addMethod("lettersonly", function (value, element) {
        return this.optional(element) || /^[a-z\s]+$/i.test(value);
    }, "Only alphabetical characters and spaces are allowed.");

    // Add a custom validation method for numbers
    $.validator.addMethod("numbersonly", function (value, element) {
        return this.optional(element) || /^[0-9]+$/i.test(value);
    }, "Only numbers are allowed.");

    // jQuery Validation for Insert Form
    $("#insert").validate({
        rules: {
            emp_id: {
                required: true,
                numbersonly: true
            },
            name: {
                required: true,
                lettersonly: true
            },
            dob: {
                required: true,
                date: true
            },
            dept: {
                required: true,
                lettersonly: true
            }
        },
        messages: {
            emp_id: {
                required: "Employee ID is required.",
                numbersonly: "Employee ID must be a number."
            },
            name: {
                required: "Name is required.",
                lettersonly: "Name must be letters and spaces only."
            },
            dob: {
                required: "Date of Birth is required.",
                date: "Please enter a valid date."
            },
            dept: {
                required: "Employee Department is required.",
                lettersonly: "Department must be letters and spaces only."
            }
        },
        submitHandler: function (form) {
            var formData = new FormData(form);
            $.ajax({
                url: 'insert.php',
                type: 'post',
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    alert(data);
                    $("#my-modal").hide();
                    $("#insert")[0].reset();
                    $("#new-pics-preview-add").empty();
                    loadEmployees();
                },
                error: function (xhr, status, error) {
                    console.error("An error occurred during form submission: " + error);
                    alert("An error occurred. Please try again.");
                }
            });
        }
    });

    // jQuery Validation for Update Form
    $("#update").validate({
        rules: {
            up_emp_id: {
                required: true,
                numbersonly: true
            },
            up_name: {
                required: true,
                lettersonly: true
            },
            up_dob: {
                required: true,
                date: true
            },
            up_dept: {
                required: true,
                lettersonly: true
            }
        },
        messages: {
            up_emp_id: {
                required: "Employee ID is required.",
                numbersonly: "Employee ID must be a number."
            },
            up_name: {
                required: "Name is required.",
                lettersonly: "Name must be letters and spaces only."
            },
            up_dob: {
                required: "Date of Birth is required.",
                date: "Please enter a valid date."
            },
            up_dept: {
                required: "Department is required.",
                lettersonly: "Department must be letters and spaces only."
            }
        },
        submitHandler: function (form) {
            var formData = new FormData(form);
            $.ajax({
                url: 'update.php',
                type: 'post',
                data: formData,
                processData: false,
                contentType: false,
                success: function (msg) {
                    alert(msg);
                    $("#update-modal").hide();
                    $("#update")[0].reset();
                    loadEmployees();
                },
                error: function (xhr, status, error) {
                    console.error(error);
                    alert("An error occurred. Please try again.");
                }
            });
        }
    });

    // New picture previews in the insert modal
    $('#pic').on('change', function (event) {
        $('#new-pics-preview-add').empty();
        if (this.files && this.files.length > 0) {
            for (var i = 0; i < this.files.length; i++) {
                var file = this.files[i];
                if (file.type.startsWith('image/')) {
                    var reader = new FileReader();
                    reader.onload = (function (file) {
                        return function (e) {
                            var img = $('<img>').attr('src', e.target.result).css({
                                'width': '100px', 'height': 'auto', 'margin-right': '5px'
                            });
                            $('#new-pics-preview-add').append(img);
                        };
                    })(file);
                    reader.readAsDataURL(file);
                }
            }
        }
    });

    // Delete data using AJAX
    $(document).on('click', '.del', function () {
        if (confirm("Are you sure you want to delete this employee?")) {
            var id = $(this).data('id');
            $.ajax({
                url: 'delete.php',
                type: 'POST',
                data: { id: id },
                success: function (response) {
                    alert(response);
                    if (response.includes("successfully")) {
                        loadEmployees();
                    }
                },
                error: function (xhr, status, error) {
                    console.error(error);
                    alert("An error occurred. Please try again.");
                }
            });
        }
    });

    // show the update modal with existing data
    $(document).on('click', '.edit-btn', function () {
        var row = $(this).closest('tr');
        var id = row.find('td:eq(1)').text();
        var name = row.find('td:eq(2)').text();
        var age = row.find('td:eq(3)').text();
        var dob = row.find('td:eq(4)').text();
        var dept = row.find('td:eq(5)').text();
        var pics = [];
        row.find('td:eq(6) img').each(function () {
            var src = $(this).attr('src');
            var filename = src.split('/').pop();
            pics.push(filename);
        });

        $('#up-emp_id').val(id);
        $('#up-name').val(name);
        $('#up-age').val(age);
        $('#up-dob').val(dob);
        $('#up-dept').val(dept);

        $('#existing-pics-container').empty();
        $('#new-pics-preview').empty();
        
        // Remove old hidden inputs from previous sessions
        $('#update input[name="pics_to_delete[]"]').remove();

        if (pics.length > 0) {
            pics.forEach(function (pic_name) {
                pic_name = pic_name.trim();
                if (pic_name) {
                    var img_url = 'uploads/' + pic_name;
                    var html = `
                        <div class="pic-preview" data-filename="${pic_name}">
                            <img src="${img_url}" style="width:100px; height:auto; margin-right:5px;"/>
                            <button type="button" class="remove-pic-btn" data-filename="${pic_name}">X</button>
                        </div>
                    `;
                    $('#existing-pics-container').append(html);
                }
            });
        }

        $("#update-modal").show();
    });

    // Event handler for removing an existing picture
    $(document).on('click', '.remove-pic-btn', function () {
        var pic_to_remove = $(this).data('filename');
        $(this).parent('.pic-preview').remove();
        $('#update').append(`<input type="hidden" name="pics_to_delete[]" value="${pic_to_remove}">`);
    });

    // Event handler for new picture previews
    $('#up-pic').on('change', function (event) {
        $('#new-pics-preview').empty();
        if (this.files && this.files.length > 0) {
            for (var i = 0; i < this.files.length; i++) {
                var file = this.files[i];
                if (file.type.startsWith('image/')) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        $('#new-pics-preview').append(`
                            <img src="${e.target.result}" style="width:100px; height:auto; margin-right:5px;"/>
                        `);
                    }
                    reader.readAsDataURL(file);
                }
            }
        }
    });
 $(document).on('change', '.status-checkbox', function() {
    // Find the closest parent row (tr) of the checkbox
    const row = $(this).closest('tr');
    const modal = $('#update-modal');

    if ($(this).prop('checked')) {
        row.addClass('faded-row');
        row.find('#up-b').hide();

        modal.find('input, select, textarea').prop('readonly', true);
        modal.find('#existing-pics-container').css('pointer-events', 'none');
        modal.find('.remove-pic-btn').hide(); // Hide buttons to delete current pics

        modal.find('#up-pic').hide();
        modal.find('label[for="up-pic"]').hide();
        modal.find('#new-pics-preview').hide();
        modal.find('#update-btn').hide();
    } else {
        row.removeClass('faded-row');
        row.find('.del').show();

        // Re-enable input fields in the modal
        modal.find('input, select, textarea').prop('readonly', false);
        modal.find('#existing-pics-container').css('pointer-events', 'auto');
        modal.find('.remove-pic-btn').show(); // Show buttons to delete current pics

        modal.find('#up-pic').show();
        modal.find('label[for="up-pic"]').show();
        modal.find('#new-pics-preview').show();
        modal.find('#update-btn').show();
    }
});
});


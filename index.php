<?php

$message = "";

if(isset($_POST['submit']))
{
    $student_name = $_POST['student_name'];
    $course = $_POST['course'];

    // Multiple modules
    $modules = "";

    if(isset($_POST['module']))
    {
        $modules = implode(", ", $_POST['module']);
    }

    $data  = "Student Name : " . $student_name . "\n";
    $data .= "Course        : " . $course . "\n";
    $data .= "Exam Modules  : " . $modules . "\n";
    $data .= "----------------------------------\n";

    file_put_contents("student_data.txt", $data, FILE_APPEND);

    $message = "Data Saved Successfully!";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Exam Form</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
        }

        .main-box{
            max-width:600px;
            margin:60px auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0px 0px 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            margin-bottom:25px;
            font-weight:bold;
        }

        .module-box{
            border:1px solid #ddd;
            padding:15px;
            border-radius:8px;
            background:#fafafa;
        }

    </style>

</head>
<body>

<div class="container">

    <div class="main-box">

        <h2>Student Exam Form</h2>

        <?php
            if($message != "")
            {
                echo "<div class='alert alert-success'>$message</div>";
            }
        ?>

        <form method="POST" id="examForm">

            <!-- Student Name -->
            <div class="mb-3">

                <label class="form-label">
                    Student Name
                </label>

                <input 
                    type="text"
                    name="student_name"
                    class="form-control"
                    required
                >

            </div>

            <!-- Course -->
            <div class="mb-3">

                <label class="form-label">
                    Course
                </label>

                <input 
                    type="text"
                    name="course"
                    class="form-control"
                    required
                >

            </div>

            <!-- Multiple Modules -->
            <div class="mb-3">

                <label class="form-label">
                    Select Exam Modules
                </label>

                <div class="module-box">

                    <div class="form-check">
                        <input 
                            class="form-check-input"
                            type="checkbox"
                            name="module[]"
                            value="M1"
                            id="m1"
                        >

                        <label class="form-check-label" for="m1">
                            M1
                        </label>
                    </div>

                    <div class="form-check">
                        <input 
                            class="form-check-input"
                            type="checkbox"
                            name="module[]"
                            value="M2"
                            id="m2"
                        >

                        <label class="form-check-label" for="m2">
                            M2
                        </label>
                    </div>

                    <div class="form-check">
                        <input 
                            class="form-check-input"
                            type="checkbox"
                            name="module[]"
                            value="M3"
                            id="m3"
                        >

                        <label class="form-check-label" for="m3">
                            M3
                        </label>
                    </div>

                    <div class="form-check">
                        <input 
                            class="form-check-input"
                            type="checkbox"
                            name="module[]"
                            value="M4"
                            id="m4"
                        >

                        <label class="form-check-label" for="m4">
                            M4
                        </label>
                    </div>

                </div>

            </div>

            <!-- Submit Button -->
            <div class="d-grid">

                <button 
                    type="submit"
                    name="submit"
                    class="btn btn-primary"
                >
                    Submit
                </button>

            </div>

        </form>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.getElementById("examForm").addEventListener("submit", function(e){

    let checked = document.querySelectorAll('input[name="module[]"]:checked');

    if(checked.length == 0)
    {
        e.preventDefault();

        alert("Please select at least one module.");
    }

});

</script>

</body>
</html>
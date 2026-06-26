<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'Student.php';

$student = new Student();

if (isset($_POST['action'])) { // Kapag may laman ung action

    if ($_POST['action'] == 'store') { // Kapag ang lamang ng action ay store magsasave

        $name = $_POST['name'];
        $course = $_POST['course'];
        $age = $_POST['age'];

        $student->store($name, $course, $age); // isave na sa table student
        exit;
    }

}

?>

<html>
    <head>
        <title>Student Managment System</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        
        <div class="container">
            <h3>Student CRUD</h3>
        
            <form id="studentForm">
                <input type="text" placeholder="Full Name" class="form-control mb-2" id="name">
                <input type="text" placeholder="Course"  class="form-control mb-2" id="course">
                <input type="number" placeholder="Age"  class="form-control mb-2" id="age">

                <button class="btn btn-primary w-100">Save</button>
            </form>
        </div>

    </body>
</html>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>

$("#studentForm").on("submit", function(e) {
    e.preventDefault();

    // Kukuha ng mga variables galing sa form
    var name = $("#name").val();
    var course = $("#course").val();
    var age = $("#age").val();

    // Makapag save ng hindi nag rereload ung page
    // at the same time is tumawag sa php function para sa save
    $.ajax({
        url: "index.php",
        type: "POST",
        data: {
            action: 'store', // to determine para mag save
            name: name,
            course: course,
            age: age,
        },
        success: function(response) {
            
            if (response == "saved") {
                alert("Student saved successfully!");
            } else {
                alert(response); // Ipapakita ang exact database error
            }
            
        },
        error: function (xhr) {
            alert('Server Error' + xhr.responseText);
        }
    })

})

// $("#").({

// })

</script>
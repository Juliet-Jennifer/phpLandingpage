<?php

include '../partials/header.php';

$name = $_POST['u'];
$ema = $_POST['e'];

echo "your name is : ".$name. " and your email is : ".$ema;



?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow mt- mb-3">
                <div class="card-header bg-primary"><h3>Registration Form</h3></div>
                <div class="card-body">
                    <form action="404.php" method="POST">
                <div class="form-group mb-2">
                    <label for="" class="fw-bold">Username</label>
                    <input type="text" class="form-control" placeholder="enter username" name="u">
                </div>
                <div class="form-group mb-2">
                    <label for="" class="fw-bold">Password</label>
                    <input type="password"class="form-control" placeholder="passwod">
                </div>
                <div class="form-group mb-2">
                    <label for="" class="fw-bold">email</label>
                    <input type="email" class="form-control" placeholder="email" name="e">
                </div>
                <div class="form-group mb-2">
                    <label for="" class="fw-bold">mobile</label>
                    <input type="number" class="form-control" placeholder="mobile">
                </div>
                <div class="form-group mb-2">
                    <label for="" class="fw-bold">DOB</label>
                    <input type="date" class="form-control" placeholder="Date of Birth">
                </div>
                <div class="form-group mb-2">
                    <label for=""class="fw-bold">Gender</label>
                    <input type="radio" name="gender" value="male">Male
                    <input type="radio" name="gender">Female
                </div>
                <div class="form-group mb-2">
                    <label for="" class="fw-bold">select course</label>
                    <select name="" id="" class="form-control">
                        <option value="">select course</option>
                        <option value="">course 1</option>
                        <option value="">course 2</option>
                        <option value="">course 3</option>
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label for="" class="fw-bold">choose image</label>
                    <input type="file" class="form-control">
                </div>
                <div class="form-group mb-2">
                    <label for="" class="fw-bold">Time to come</label>
                    <input type="time" class="form-control">
                </div>
             <div class="form-group mb-2">
                    <label for="" class="fw-bold">description</label>
                    <textarea name="" id="" class="form-control"></textarea>
                </div>

                <div class="form-group mb-2">
                    <button type="submit" class="btn btn-primary ">SUBMIT</button>
                    <button type="clear" class="btn btn-danger">CLEAR</button>                
                   
                </div>


            </form>
                </div>
            </div>
        </div>
    </div>
</div>



<?php
include '../partials/footer.php';
?>
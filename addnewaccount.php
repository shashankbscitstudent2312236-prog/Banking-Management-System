<?php
session_start();
if(!isset($_SESSION['loginid'])){
    header('location:manager_login.php');
}
require 'includes/db_conn.php';

// FORM SUBMIT
if(isset($_POST['submit'])){

    $filename = $_FILES['profile_pic']['name'];
    $tmpname  = $_FILES['profile_pic']['tmp_name'];

    $folder = "uploads/" . $filename;

    if(move_uploaded_file($tmpname, $folder)){

        $sql = "INSERT INTO useraccounts 
        (name,aadhaar,gender,email,phonenumber,city,address,password,profile,dob,accountno,accounttype,deposit,occupation) 
        VALUES 
        ('".$_POST['name']."',
        '".$_POST['aadhaar']."',
        '".$_POST['gender']."',
        '".$_POST['email']."',
        '".$_POST['phonenumber']."',
        '".$_POST['city']."',
        '".$_POST['address']."',
        '".$_POST['password']."',
        '".$filename."',
        '".$_POST['dob']."',
        '".$_POST['accountno']."',
        '".$_POST['accounttype']."',
        '".$_POST['deposit']."',
        '".$_POST['occupation']."')";

        if(!$conn->query($sql)){
            echo "<div class='alert alert-danger'>Error: ".$conn->error."</div>";
        } else {
            echo "<div class='alert alert-success text-center'>Account Added Successfully</div>";
        }

    } else {
        echo "<div class='alert alert-danger'>File Upload Failed</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Account</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">
<div class="card">
<div class="card-header bg-primary text-white">
<h4 class="text-center">Add New Account</h4>
</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-6">
<label>Aadhaar</label>
<input type="text" name="aadhaar" pattern="\d{12}" class="form-control" required>
</div>

<div class="col-md-6 mt-3">
<label>Gender</label>
<select name="gender" class="form-control" required>
<option value="">Select</option>
<option>Male</option>
<option>Female</option>
</select>
</div>

<div class="col-md-6 mt-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="col-md-6 mt-3">
<label>Phone</label>
<input type="text" name="phonenumber" class="form-control" required>
</div>

<div class="col-md-6 mt-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="col-md-6 mt-3">
<label>City</label>
<input type="text" name="city" class="form-control" required>
</div>

<div class="col-md-6 mt-3">
<label>Address</label>
<input type="text" name="address" class="form-control" required>
</div>

<div class="col-md-6 mt-3">
<label>Profile Picture</label>
<input type="file" name="profile_pic" class="form-control" required>
</div>

<div class="col-md-6 mt-3">
<label>DOB</label>
<input type="date" name="dob" class="form-control" required>
</div>

<div class="col-md-6 mt-3">
<label>Account No</label>
<input type="text" name="accountno" value="<?php echo time(); ?>" class="form-control" readonly>
</div>

<div class="col-md-6 mt-3">
<label>Account Type</label>
<select name="accounttype" class="form-control">
<option>Saving</option>
<option>Current</option>
</select>
</div>

<div class="col-md-6 mt-3">
<label>Deposit</label>
<input type="number" name="deposit" class="form-control" required>
</div>

<div class="col-md-6 mt-3">
<label>Occupation</label>
<input type="text" name="occupation" class="form-control" required>
</div>

</div>

<div class="text-right mt-4">
<button type="submit" name="submit" class="btn btn-primary">Register</button>
</div>

</form>

</div>
</div>
</div>

</body>
</html>
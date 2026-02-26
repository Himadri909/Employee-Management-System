<?php 
include('conn.php'); 

$result = [
    'id'=>'',
    'name'=>'',
    'gender'=>'',
    'email'=>'',
    'department'=>'',
    'address'=>''
];

// Search Data
if(isset($_POST['search'])){

    $id = $_POST['searchID'];

    $query = "SELECT * FROM employeedata WHERE id='$id'";
    $run = mysqli_query($conn,$query);

    if(mysqli_num_rows($run)>0){
        $result = mysqli_fetch_assoc($run);
    }else{
        echo "<script>alert('No Record Found')</script>";
    }
}


//Save Data
if(isset($_POST['save'])){

    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $address = $_POST['address'];

    $query = "INSERT INTO employeedata(name,gender,email,department,address)
              VALUES('$name','$gender','$email','$department','$address')";

    $run = mysqli_query($conn,$query);

    if($run){
        echo "<script>alert('Data Saved Successfully')</script>";
    }else{
        echo "<script>alert('Failed To Save Data')</script>";
    }
}

// Delete Data
if(isset($_POST['delete'])){
    $id = $_POST['searchID'];

    $query = "DELETE FROM employeedata WHERE id = '$id'";
    $run = mysqli_query($conn,$query);

    if($run){
        echo "<script>alert('Data Deleted Sucessfullly')</script>";

    }
    else{
        echo "<script>alert('Failed To Delete Data')</script>";
    }
}

// Clear Data
if(isset($_POST['clear'])){
    $result = [
        'id'=>'',
        'name'=>'',
        'gender'=>'',
        'email'=>'',
        'department'=>'',
        'address'=>''
    ];
}

// Modify Data
 if(isset($_POST['modify'])){
    $id = $_POST['searchID'];
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $address = $_POST['address'];

    $query = "UPDATE `employeedata` SET `name`='$name',
    `gender`='$gender',`email`='$email',`department`='$department',`address`='$address' WHERE id = $id";
    $run = mysqli_query($conn,$query);

      if($run){
        echo "<script>alert('Data Updated Sucessfullly')</script>";

    }
    else{
        echo "<script>alert('Failed To Updated Data')</script>";
    }
 }
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employee Management System</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Employee Management System</h2>

<div class="form">
<form method="POST">
<input type="text" name="searchID" class="textfield" placeholder="Search ID"
value="<?php echo $result['id']; ?>">
<input type="text" name="name" class="textfield" placeholder="Employee Name"
value="<?php echo $result['name']; ?>">
<select name="gender">
<option value="Not Selected">Select Gender</option>
<option value="Female" <?php if($result['gender']=="Female") echo "selected"; ?>>Female</option>
<option value="Male" <?php if($result['gender']=="Male") echo "selected"; ?>>Male</option>
<option value="Other" <?php if($result['gender']=="Other") echo "selected"; ?>>Other</option>
</select>
<input type="text" name="email" class="textfield" placeholder="Email Address"
value="<?php echo $result['email']; ?>">
<select name="department">
<option value="Not Selected">Select Department</option>
<option value="IT" <?php if($result['department']=="IT") echo "selected"; ?>>IT</option>
<option value="Accountant" <?php if($result['department']=="Accountant") echo "selected"; ?>>Accountant</option>
<option value="Sales" <?php if($result['department']=="Sales") echo "selected"; ?>>Sales</option>
<option value="HR" <?php if($result['department']=="HR") echo "selected"; ?>>HR</option>
<option value="Bussiness Devlopment" <?php if($result['department']=="Bussiness Devlopment") echo "selected"; ?>>Bussiness Devlopment</option>
<option value="Marketing" <?php if($result['department']=="Marketing") echo "selected"; ?>>Marketing</option>
</select>
<textarea name="address" placeholder="Address"><?php echo $result['address']; ?></textarea>
<input type="submit" value="Search" name="search" class="btn" style="background-color:#808080;">
<input type="submit" value="Save" name="save" class="btn" style="background-color:#008000;">
<input type="submit" value="Modify" name="modify" class="btn" style="background-color:#ffa500;">
<input type="submit" value="Delete" name="delete"
class="btn" style="background-color:#ff0000;"
onclick="return checkdelete()">
<input type="submit" value="Clear" name="clear" class="btn" style="background-color:#0000ff;">
</form>
</div>
</div>
</body>
</html>
<script>
    function checkdelete(){
       return confirm('Are you sure you want to delete this record?');
    }
</script>
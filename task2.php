<?php
$name = $email = $age = $gender = $course = "";
$nameErr = $emailErr = $ageErr = $genderErr = $courseErr = "";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    if(empty($_POST['name'])){
        $nameErr="name is required";
    }else{
         $name=$_POST['name'];
        }

    if(empty($_POST['email'])){
         $emailErr="email is required";
         }
    else{
        $email=$_POST['email'];
     if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
      $emailErr="invlaid email";
     }else{
            $email=$_POST['email'];
          }
      }
     if(empty($_POST['age'])){
         $ageErr="age is required";
     }else{
        $age=$_POST['age'];
     if(!is_numeric($age)){
        $ageErr= "age must be numeric";
        }
     else if($age<=17){
        $ageErr= "age must be greater than 17";
         }
      else{
         $age=$_POST['age'];
        }
}
           
   if(empty($_POST['gender'])){
    $genderErr= "Gender is required";
    }else{
      $gender=$_POST['gender'];
    }
     if(!empty($_POST['course'])){
         $course=$_POST['course'];
        }
        }
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
</head>
<body>
<h2>STUDENT REGISTRATION FORM</h2>
<form action="" method="POST">
Name:
<input type="text" name="name">
<span style="color:red;"><?php echo $nameErr; ?></span>
<br>
<br>
Email:
<input type="text" name="email">
<span style="color:red;"><?php echo $emailErr; ?></span>
<br>
<br>
Age:
<input type="text" name="age">
<span style="color:red;"><?php echo $ageErr; ?></span>
<br>
<br>
Gender:
<input type="radio" name="gender" value="male">Male
<input type="radio" name="gender" value="female">Female
<span style="color:red;"><?php echo $genderErr; ?></span>
<br>
<br>
Courses:
<select name="course">
<option name="course">BE</option>
<option name="course">BBA</option>
<option name="course">BCA</option>
<option name="course">BA</option>
</select>
<span style="color:red;"><?php echo $courseErr; ?></span>
<br>
<br>
<button type="submit">Submit</button>
</form>
</body>
</html>
<?php
if($name && $email && $age && $gender && $course){
echo "<h3>REGISTRATION SUCCESSFULL!!!!</h3>";
echo "<br>";
echo "Name: $name <br>";
echo "Email: $email <br>";
echo "Age: $age <br>";
echo "Gender: $gender <br>";
echo "Course: $course <br>";
}
?>
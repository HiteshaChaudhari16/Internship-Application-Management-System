<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
		  <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student Registration Form</h1>

    <form method="POST" >

        Name:<input type="text" name="name" required><br><br>
        E-mail:<input type="email" name="email" required><br><br>
        Password:<input type="text" name="password"><br><br>

        <input type="submit" name="sb" value="Register">
    </form>

    <?php
    $conn = mysqli_connect('localhost','root','','db');

    if(isset($_POST['sb']))
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $query = "INSERT INTO mydata(name,email,password) VALUES ('$name','$email','$password')";

        if(mysqli_query($conn, $query))
        {
            echo "Data insert successfully";
            
        }
        else
        {
            echo "error";
        }
    }
    ?>
</body>
</html>

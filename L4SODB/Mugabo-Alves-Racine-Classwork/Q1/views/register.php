<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            background: white
        }
.cont{
    box-shadow: 1px 3px 20px black;
    width: 30rem;
    border-radius: 12px;
    margin-left: 25%;
    height: 50rem;
margin-top: 10%;
font-size: 20px;

}
button{
    width: 150px;
    border: none;
}
input{
    width: 250px;
    height: 30px;
}
        label{
            font-size: 20px;
        }
        .center{
            margin-top: 20px;
        }
        .center > input{
margin: 15px;
        }
        center{
            margin: 5%;}
 h1{
                text-align: center;
            }

            a{
                color: green;
                text-decoration: none;
                     }
    </style>
</head>
<body>
<div class="cont">
    <h1 style = "margin-top: 30px;">Register</h1>
    <form action="../controller/register.php" method="POST">
    <center>
            <label for="username">Enter the student name</label><br>
            <div class="center">

<input type="text" name="studentname" placeholder="Enter name..."><br>
  <label for="studentage" >Enter the age</label><br>
<input type="number" name="studentage" placeholder="Enter age..."><br>
<label for="email">
    Enter the email
</label>    <input type="email" placeholder="Enter email..." name="email"><br><label for="marks">
    Enter the marks
</label>    <input type="number" placeholder="Enter the marks" name="studentmarks"><br>
<button type="submit" name="submit">Register</button>
<p>already have account? <a href="login.php">Sign In</a></p>
</div>
    </form>
    </div>
    </center>
</body>
</html>
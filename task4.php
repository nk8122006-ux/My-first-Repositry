<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Page</title>
    <style>
        h1
        {
        color: #000;
        text-align:center;
        font-family:forte;
        }
        .box{
            height: 800px;
            width: 400px;
            border:1px solid;
            margin:30px auto;
            align-item:center;
            background:brown;
        
        }
        form{
            margin-top:15px;
            text-align:center;
        
        
        }
    </style>
</head>
<body>
        
           <div class="box">
            <h1>Form Page</h1> 
        <form action="task4code.php" method="post">
        Enter your Name:
        <input type="text" placeholder="Enter your name" name="name" requred><br><br>
        Enter your Email:
        <input type="email " placeholder="Enter your Email" name="email"requred> <br> <br>
        Enter your Password:
        <input type="password" placeholder="Enter your Password" name="password" requred><br><br>
        Enter Your Conform Password:
        <input type="password" placeholder="Enter your Conformpassword" name="cpassword"> <br> <br>
        Enter your Phone number
        <input type="tel" placeholder ="Enter phone number" name="pnumber" requred>
        Enter your Gender:
        <input type="radio" name="gender" value="male"  >Male 
        <input type="radio" name="gender"  value="female">Female
        <br><br>
        <button>Save</button>
        

    </form>
    </div>

</body>
</html>
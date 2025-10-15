<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            background-color:lightblue;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            font-size: 20px;
            line-height: normal;
            letter-spacing:normal;
            color:seagreen;
        }
        .form{
            display: grid;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .formStyle{
            background-color: rgb(138, 190, 207);
            padding: 50px;
            border-radius: 15px;
            width: 400px;
        }
        form label{
        margin-bottom: 25px;
        width: 100px;
       }
       form input{
        margin-bottom: 25px;
        width: 100px;
        border: 1px solid;
        border-radius: 4px;
        border-color: gray;
       }
       form button{
        margin-top: 40px;
        padding: 10px 40px;
        color:white;
        border-radius: 4px;
        background-color: orangered;
        cursor: pointer;
        border: 1px solid;
       }
    </style>
</head>
<body>
    <div class="form">
    <form action="{{ route('register')}}" method="POST" class="formStyle">
    @csrf
    <label for="firstname">Firstname:</label>
    <input type="text" name="firstname"><br>

    
    <label for="lastname">Lastname:</label>
    <input type="text" name="lastname"><br>
 
    
    <label for="email">Email:</label>
    <input type="email" name="email"><br>

    
    <label for="password">Password:</label>
    <input type="password" name="password" placeholder="Password must not be less than 8 characters"><br>
  
    
    <label for="department">Department:</label>
    <input type="text" name="department"><br>


    <label for="pf_no">PF No:</label>
    <input type="text" name = "pf_no"><br>
   

    <button type="submit">Register</button>
    </form>
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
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
    <form action="{{ route('login') }}" method="POST" class="formStyle">
    @csrf
    <label for="pf_no">PF no:</label>
    <input type="string" name="pf_no" id="pf_no" required><br>

    <label for="password">Password:</label>
    <input type="password" name="password" id="password" required><br>

    <button type="submit">Login</button>
    </form>
<div>
</body>
</html>

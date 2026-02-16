<!DOCTYPE html>
<html>
<head>
<title>Login OOP</title>

<style>
    
body{
    font-family: Arial;
    background: linear-gradient(135deg, #fbc2eb, #fcd5ce);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.card{
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    width:300px;
}

input,select{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:10px;
    background:#007bff;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

</style>
</head>

<body>

<div class="card">

<h2>Login User</h2>

<form action="login.php" method="POST">

Username:
<input type="text" name="username" required>

Password:
<input type="password" name="password" required>

Role:
<select name="role">
<option value="admin">Admin</option>
<option value="member">Member</option>
</select>

<button type="submit">Login</button>

</form>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="../../assets/css/styles.css"> 
</head>
<body>
  <div class="register-container">
    <form class="register-form" action="index.php?page=loginController" method="POST">
      <h2 class="form-title">Login</h2>
      

      <div class="form-group">
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" >
      </div>
      
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter a password" >
      </div>
      <button type="submit" class="btn-register">Login</button>
      <div style="text-align: center;">
       <a href="index.php?page=register">Create New Account</a>
    </div>
      </form>

  </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="../../assets/css/styles.css"> 
</head>
<body>
  <div class="register-container">
    <form class="register-form" action="index.php?page=sign-up" method="POST">
      <h2 class="form-title">Create Account</h2>
      
      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="Enter your full name" >
      </div>
      
      <div class="form-group">
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" >
      </div>
      
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter a password" >
      </div>
      
      <div class="form-group">
        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" >
      </div>
      
      <button type="submit" class="btn-register">Register</button>
          <p class="text-center mt-3">Already Have Account ?<br><a href="index.php?page=login">Login Here</a></p>
    </form>

  </div>
</body>
</html>

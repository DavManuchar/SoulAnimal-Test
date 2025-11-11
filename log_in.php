<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>log in</title>
  <link rel="stylesheet" href="main.css">
</head>
<body>
<div class="container">
  <div class="form">
    <div class="input-field">
      <span class="log_span" id="span_err">Log In</span>
    </div>
    <div class="input-field">
      <label for="email">Email</label>
      <input class="input_log" type="email" placeholder="example@example.com" id="email" name="mail">
    </div>
    <div class="input-field">
      <label for="password">Password</label>
      <input class="input_log" type="password" placeholder="********" id="password" name="password">
    </div>
    <div class="action">
      <a href="register.php">Register?</a>
      <input id="log_in" class="btn" type="button" value="Log in">
    </div>
  </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="register.js"></script>
</body>
</html>
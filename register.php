<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="main.css">
</head>
<body>
<div class="container">
  <form name="file_upload" enctype="multipart/form-data">
    <div class="form">
      <div class="input-field">
        <span class="log_span">Register</span>
      </div>
      <div class="input-field">
        <label for="email" id="nicklab">Nickname</label>
        <input class="input_log" type="text" placeholder="User65498656" id="nickname" name="phone_number">
      </div>
      <div class="input-field">
        <label for="email" id="nname">Email</label>
        <input class="input_log" type="email" placeholder="example@example.com" id="email" name="email">
      </div>
      <div class="input-field">
        <label for="password">Password</label>
        <input class="input_log" type="password" placeholder="********" id="password" name="password">
      </div>
      <div class="action">
        <a href="log_in.php">Log In?</a>
        <input type="button" value="Register" id="btn" class="btn">
      </div>
    </div>
  </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="log_in.js"></script>

</body>
</html>
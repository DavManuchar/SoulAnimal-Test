

<?php 
require_once 'db.php';
session_start();

if (isset($_POST) && !empty($_POST['action'])) {
  if ($_POST['action'] == 'register') {
    extract($_POST);
    $query = "INSERT INTO `user`( `nickname`,`email`, `password`) VALUES ('$nick','$mail','$password')";
    $result = $conn->query($query);
    echo json_encode(['success' => true]);
    exit; 
  }
}

if (isset($_GET) && !empty($_GET['action'])) {
  if ($_GET['action'] == 'log_in') {
    extract($_GET);

    $mail_check = "SELECT `id` FROM `user` WHERE `email` = '$mail'";
    $result_mail = $conn->query($mail_check);
    if($result_mail->num_rows > 0){
      $password_check = "SELECT `password` FROM `user` WHERE `email` = '$mail'";
      $password_res = $conn->query($password_check);
      $password_res = $password_res->fetch_assoc();
      $id = "SELECT `id` FROM `user` WHERE `email` = '$mail'";
      $id_result = $conn->query($id);
      $id_result = $id_result->fetch_assoc();
      if($password_res['password'] == $password){
        echo json_encode(['success' => true]);
        exit;
      }else{
        echo json_encode(['success' => false , 'error' => 'password']);
        exit;
      }
    }
    else{
      echo json_encode(['success' => false, 'error' => 'email']);
      exit;
    }
  }
}

?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="log_in.js"></script>
<?php 
require_once 'db.php';
session_start();

if (isset($_POST) && !empty($_POST['action'])) {
  if ($_POST['action'] == 'sel') {
    extract($_POST);
    if($_SESSION['next'] == 10){
      $_SESSION['next'] = $_SESSION['next'] + 1;
      $wins = [];
      for($i = 0; $i < count($array); $i++){
        $_SESSION['results'][$array[$i]] = $_SESSION['results'][$array[$i]] + 1;
      }
      for($i = 0; $i < count($_SESSION['results']); $i++){
        if($_SESSION['results'][$i] == max($_SESSION['results'])){
          array_push($wins, $i);
        }
      }
      $win = $wins[array_rand($wins)];
      echo json_encode(['success' => false , 'win' => $win]);
      exit;
    }else{
      $_SESSION['next'] = $_SESSION['next'] + 1;
      for($i = 0; $i < count($array); $i++){
        $_SESSION['results'][$array[$i]] = $_SESSION['results'][$array[$i]] + 1;
      }
      echo json_encode(['success' => true]);
      exit;
    }
  }
}

?>
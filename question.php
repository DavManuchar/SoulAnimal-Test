<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Telegrammus</title>
  <link rel="shortcut icon" href="icon.jpg">
  <link rel="stylesheet" href="main.css">
</head>
<body>
<?php 
require_once 'db.php';
  session_start(); ?>
  <div style="width:max-content;height:auto;cursor:pointer;" onclick="document.location='main.php'">
     <svg xmlns="http://www.w3.org/2000/svg" fill="#000000" width="50px" height="50px" viewBox="-4.5 0 32 32" version="1.1">
       <path d="M19.469 12.594l3.625 3.313c0.438 0.406 0.313 0.719-0.281 0.719h-2.719v8.656c0 0.594-0.5 1.125-1.094 1.125h-4.719v-6.063c0-0.594-0.531-1.125-1.125-1.125h-2.969c-0.594 0-1.125 0.531-1.125 1.125v6.063h-4.719c-0.594 0-1.125-0.531-1.125-1.125v-8.656h-2.688c-0.594 0-0.719-0.313-0.281-0.719l10.594-9.625c0.438-0.406 1.188-0.406 1.656 0l2.406 2.156v-1.719c0-0.594 0.531-1.125 1.125-1.125h2.344c0.594 0 1.094 0.531 1.094 1.125v5.875z"/>
    </svg>
  </div>
  <?php if(isset($_GET['out'])){
    if($_GET['out'] == 'start'){
      $_SESSION['next'] = 1;
      $id = $_SESSION['next'];
      if(isset($_GET['lang']) && $_GET['lang'] == 'arm'){?>
        <div style="display:none;" class="lang" id="arm"></div>
        <?php 
        $words_sel = "SELECT * FROM `quesarm` WHERE `id` = $id";
        $result_word = $conn->query($words_sel);
        $result_word = $result_word->fetch_assoc();
      }else{ ?>
        <div style="display:none;" class="lang" id="rus"></div>
        <?php 
        $words_sel = "SELECT * FROM `ques` WHERE `id` = $id";
        $result_word = $conn->query($words_sel);
        $result_word = $result_word->fetch_assoc();
          
      }

      $_SESSION['results'] = [0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0];
      ?>
      <div class="sc-cPiKLX bgZKQp animate"><div class="sc-fPXMVe jyZFde"><h2 class="sc-fqkvVR sc-dLMFU fXdmcn rAtNM"><span class="harc" id="harc<?php echo $id; ?>"><?php echo $_SESSION['next']; ?>. <?php echo $result_word['question']; ?></span></h2>

      <div class="sc-eDPEul kfQJKZ"><div class="sc-fPXMVe kdRgAU"><label name="select" id="a" class="sc-bypJrT iSzTUG"><div class="sc-gmPhUn eezUBQ"><div class="sc-klVQfs cAtDii"></div></div><div>
      <div class="sc-jnOGJG kjrEwN"><span class="grKVWt"><?php echo $result_word['a']; ?></span></div></div></label>
      </div></div>
      <div class="sc-eDPEul kfQJKZ"><div class="sc-fPXMVe kdRgAU"><label name="select" id="b" class="sc-bypJrT iSzTUG"><div class="sc-gmPhUn eezUBQ"><div class="sc-klVQfs cAtDii"></div></div><div>
      <div class="sc-jnOGJG kjrEwN"><span class="grKVWt"><?php echo $result_word['b']; ?></span></div></div></label>
      </div></div>
      <div class="sc-eDPEul kfQJKZ"><div class="sc-fPXMVe kdRgAU"><label name="select" id="c" class="sc-bypJrT iSzTUG"><div class="sc-gmPhUn eezUBQ"><div class="sc-klVQfs cAtDii"></div></div><div>
      <div class="sc-jnOGJG kjrEwN"><span class="grKVWt"><?php echo $result_word['c']; ?></span></div></div></label>
      </div></div>
      <div class="sc-eDPEul kfQJKZ"><div class="sc-fPXMVe kdRgAU"><label name="select" id="d" class="sc-bypJrT iSzTUG"><div class="sc-gmPhUn eezUBQ"><div class="sc-klVQfs cAtDii"></div></div><div>
      <div class="sc-jnOGJG kjrEwN"><span class="grKVWt"><?php echo $result_word['d']; ?> </span></div></div></label>
      </div></div>
    
      </div></div>
    <?php 
    }elseif($_GET['out'] == 'restart' && isset($_SESSION['next']) && $_SESSION['next'] < 11){ 
      $id = $_SESSION['next'];
      if(isset($_GET['lang']) && $_GET['lang'] == 'arm'){?>
        <div style="display:none;" class="lang" id="arm"></div>
        <?php 
        $words_sel = "SELECT * FROM `quesarm` WHERE `id` = $id";
        $result_word = $conn->query($words_sel);
        $result_word = $result_word->fetch_assoc();
      }else{ ?>
        <div style="display:none;" class="lang" id="rus"></div>
        <?php 
        $words_sel = "SELECT * FROM `ques` WHERE `id` = $id";
        $result_word = $conn->query($words_sel);
        $result_word = $result_word->fetch_assoc();
          
      }
      ?>
        <div class="sc-cPiKLX bgZKQp animate"><div class="sc-fPXMVe jyZFde"><h2 class="sc-fqkvVR sc-dLMFU fXdmcn rAtNM"><span class="harc" id="harc<?php echo $id; ?>"><?php echo $_SESSION['next']; ?>. <?php echo $result_word['question']; ?></span></h2>

        <div class="sc-eDPEul kfQJKZ"><div class="sc-fPXMVe kdRgAU"><label name="select" id="a" class="sc-bypJrT iSzTUG"><div class="sc-gmPhUn eezUBQ"><div class="sc-klVQfs cAtDii"></div></div><div>
        <div class="sc-jnOGJG kjrEwN"><span class="grKVWt"><?php echo $result_word['a']; ?></span></div></div></label>
        </div></div>
        <div class="sc-eDPEul kfQJKZ"><div class="sc-fPXMVe kdRgAU"><label name="select" id="b" class="sc-bypJrT iSzTUG"><div class="sc-gmPhUn eezUBQ"><div class="sc-klVQfs cAtDii"></div></div><div>
        <div class="sc-jnOGJG kjrEwN"><span class="grKVWt"><?php echo $result_word['b']; ?></span></div></div></label>
        </div></div>
        <div class="sc-eDPEul kfQJKZ"><div class="sc-fPXMVe kdRgAU"><label name="select" id="c" class="sc-bypJrT iSzTUG"><div class="sc-gmPhUn eezUBQ"><div class="sc-klVQfs cAtDii"></div></div><div>
        <div class="sc-jnOGJG kjrEwN"><span class="grKVWt"><?php echo $result_word['c']; ?></span></div></div></label>
        </div></div>
        <div class="sc-eDPEul kfQJKZ"><div class="sc-fPXMVe kdRgAU"><label name="select" id="d" class="sc-bypJrT iSzTUG"><div class="sc-gmPhUn eezUBQ"><div class="sc-klVQfs cAtDii"></div></div><div>
        <div class="sc-jnOGJG kjrEwN"><span class="grKVWt"><?php echo $result_word['d']; ?> </span></div></div></label>
        </div></div>
        
        </div></div>
    <?php }else{
      header('Location: main.php');
    }
  }else{
    header('Location: main.php');
  }
?>
<div class="div_svg" style="display:flex;width: max-content;gap:20px;cursor:pointer; height:max-content; margin:auto;padding:30px;">
<svg onclick="document.location='https://t.me/Wallpapers76'" xmlns="http://www.w3.org/2000/svg" fill="#000000" width="50px" height="50px" viewBox="0 0 32 32" version="1.1">
<path d="M22.122 10.040c0.006-0 0.014-0 0.022-0 0.209 0 0.403 0.065 0.562 0.177l-0.003-0.002c0.116 0.101 0.194 0.243 0.213 0.403l0 0.003c0.020 0.122 0.031 0.262 0.031 0.405 0 0.065-0.002 0.129-0.007 0.193l0-0.009c-0.225 2.369-1.201 8.114-1.697 10.766-0.21 1.123-0.623 1.499-1.023 1.535-0.869 0.081-1.529-0.574-2.371-1.126-1.318-0.865-2.063-1.403-3.342-2.246-1.479-0.973-0.52-1.51 0.322-2.384 0.221-0.23 4.052-3.715 4.127-4.031 0.004-0.019 0.006-0.040 0.006-0.062 0-0.078-0.029-0.149-0.076-0.203l0 0c-0.052-0.034-0.117-0.053-0.185-0.053-0.045 0-0.088 0.009-0.128 0.024l0.002-0.001q-0.198 0.045-6.316 4.174c-0.445 0.351-1.007 0.573-1.619 0.599l-0.006 0c-0.867-0.105-1.654-0.298-2.401-0.573l0.074 0.024c-0.938-0.306-1.683-0.467-1.619-0.985q0.051-0.404 1.114-0.827 6.548-2.853 8.733-3.761c1.607-0.853 3.47-1.555 5.429-2.010l0.157-0.031zM15.93 1.025c-8.302 0.020-15.025 6.755-15.025 15.060 0 8.317 6.742 15.060 15.060 15.060s15.060-6.742 15.060-15.060c0-8.305-6.723-15.040-15.023-15.060h-0.002q-0.035-0-0.070 0z"/>
</svg>
<svg onclick="document.location='https://www.tiktok.com/@telegrammus?is_from_webapp=1&sender_device=pc'" xmlns="http://www.w3.org/2000/svg" fill="#000000" width="50px" height="50px" viewBox="0 0 24 24" xml:space="preserve"><path d="M19.589 6.686a4.793 4.793 0 0 1-3.77-4.245V2h-3.445v13.672a2.896 2.896 0 0 1-5.201 1.743l-.002-.001.002.001a2.895 2.895 0 0 1 3.183-4.51v-3.5a6.329 6.329 0 0 0-5.394 10.692 6.33 6.33 0 0 0 10.857-4.424V8.687a8.182 8.182 0 0 0 4.773 1.526V6.79a4.831 4.831 0 0 1-1.003-.104z"/></svg>
</div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="main.js"></script>
</body>
</html>
var pasww = false
var mailww = false
var button = false

var inputText = document.getElementById('email')
var n = document.getElementById('nickname')
var pass = document.getElementById('password')

function ValidateEmail() {

  var mailformat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
  if (inputText.value.match(mailformat)) {
    inputText.style.border = '1px solid green'
    inputText.style.color = 'green'
    mailww = true
  }
  else {
    inputText.style.border = '1px solid red'
    inputText.style.color = 'red'
    mailww = false
  }

  if (pass.value.length > 7 && pass.value.length < 16) {
    pass.style.border = '1px solid green'
    pass.style.color = 'green'
    pasww = true
  }
  else {
    pass.style.border = '1px solid red'
    pass.style.color = 'red'
    pasww = false
  }

  if (mailww == true && pasww == true) {
    button = true
  }
  
}

$("#btn").click(function () {
  if(button == true){
    $.ajax({
      url: 'regist_ex.php',
      method: 'POST',
      data: { action: 'register', mail: inputText.value, nick: n.value, password: pass.value},
      success: function (data) {
        data = JSON.parse(data)
        if (data.success == true){
          alert('thanks for registering')
          document.location = 'main.php'
        }
      }
    });
  }else{
    ValidateEmail()
  }

}) 


$("input").on("change input", function () {
  ValidateEmail()
});
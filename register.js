$('#log_in').click(function(){
  var email = document.getElementById('email')
  var pass = document.getElementById('password')

  $.ajax({
    url: 'regist_ex.php',
    method: 'GET',
    data: { action: 'log_in', mail: email.value,password: pass.value},
    success: function (data) {
      data = JSON.parse(data)
      if (data.success == false){
        if(data.error == 'email'){
          email.style.border = '1px solid red'
          email.style.color = 'red'
          $('#span_err').css('color', 'red')
          $('#span_err').html(`Invalid Email`)
        }else{
          pass.style.border = '1px solid red'
          pass.style.color = 'red'
          $('#span_err').css('color', 'red')
          $('#span_err').html(`Invalid Password`)
        }
      }
      else{
        alert('You are logged into your account')
        document.location = 'main.php'
      }
    }
  });
})

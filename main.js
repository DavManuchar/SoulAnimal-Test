harcer = [{
  id: 1,
  a: [1, 9, 17],
  b: [0, 4,6, 11],
  c: [2, 3, 5, 7, 8, 10, 12, 18, 19],
  d: [3, 13,14, 15]
},
{
  id: 2,
  a: [3, 4, 6, 9, 10, 11],
  b: [0, 2, 5, 8, 12, 18, 19],
  c: [1,13,15,17],
  d: [7,14]
},
{
  id: 3,
  a: [6,7,8, 9,15],
  b: [0, 1, 2, 3, 5, 8, 12,13, 18, 19],
  c: [10,14,17],
  d: [4, 11]
},
{
  id: 4,
  a: [2,5,10,12],
  b: [3,7, 9,11, 12],
  c: [0,1,4,14, 18, 19],
  d: [6,8, 15, 13,17]
},
{
  id: 5,
  a: [2, 4, 8, 11, 16, 19],
  b: [0, 1, 9, 17],
  c: [3, 6,15,18],
  d: [5,7,10,12, 13,14]
},
{
  id: 6,
  a: [1, 5, 7, 11,12],
  b: [0, 2, 3, 4, 6, 8,10, 16, 17, 19],
  c: [5, 9,15, 18],
  d: [2,13,14]
},
{
  id: 7,
  a: [5, 7, 9, 11,19],
  b: [0, 1, 2, 3, 4, 13, 16, 17],
  c: [6,9, 18],
  d: [8, 10, 12, 14, 15]
},
{
  id: 8,
  a: [3,5,6,13],
  b: [0,2, 4,8,10,14, 18, 19],
  c: [7,12,15],
  d: [1,9,11,17]
},
{
  id: 9,
  a: [8,10],
  b: [3,6,7,9,13],
  c: [5,12,14,15],
  d: [0,1,2,4,11,16,17,18,19]
},
{
  id: 10,
  a: [1,2,3,10,13,17],
  b: [5,14],
  c: [2,4,7,9,12],
  d: [0,6,8,11,15,18,19]
}]

$('[name="select"]').click(function(){
  id = $('.harc').attr('id')
  id1 = id.replace('harc','')
  id2 = Number(id1)
  varyant = $(this).attr('id')
  lang = $('.lang').attr('id')
  for(i = 0; i < 10; i++){
    if(harcer[i]['id'] == id2){
      ham = harcer[i][varyant]
      $.ajax({
        url: 'check.php',
        method: 'POST',
        data: {action: 'sel',array:ham},
        success: function (data) {
          data = JSON.parse(data)
          if (data.success == true){
            document.location = 'question.php?lang='+ lang +'&out=restart'
          }
          else{
            win = data.win
            document.location = 'result.php?lang='+ lang +'&out=' + win
          }
        }
      })
    }
  }
})
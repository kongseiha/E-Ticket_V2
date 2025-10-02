
$(".dataTables").on("click", ".btnEditPosition", function(){
    
       var idPosition = $(this).attr('idPosition');
      
       var data_js = new FormData();
       data_js.append("idPosition",idPosition);
   
           $.ajax({
   
               url:"PositionAjax.php",
               method: "POST",
               data: data_js,
               cache: false,
               contentType: false,
               processData: false,
               dataType: "json",
           success: function(respone){
               
               $("#editPosition").val(respone["et_postionName"]);
               $("#id_Position").val(respone["id"]);
 
   
           }
       
       });
      
      
      });
    
/*=============================================
DELETE USER
=============================================*/

$(".dataTables").on("click", ".btnDeletePosition", function(){
     var idPosition = $(this).attr("idPosition");   
    

    swal({
        title: 'Are you sure to delete ?',
      text: "If it is not, you can cancel the action!",
        type: 'warning',
       showCancelButton: true,
        confirmButtonColor: '#3085d6',
       cancelButtonColor: '#d33',
        cancelButtonText: 'Cancel',
        confirmButtonText: 'Yes, deleted !'
   }).then(function (result){
        if(result.value){

            window.location ="index.php?route=position&idPosition="+idPosition;
        }

    })

});


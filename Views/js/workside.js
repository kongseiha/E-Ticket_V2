
$(".dataTables").on("click", ".btnEditWorkside", function(){

    //We call from HTML FORM
    
        var idWorkside = $(this).attr('idWorkside');
       console.log("id",idWorkside);
       var data_js = new FormData();

       data_js.append("idWorkside",idWorkside);
   
           $.ajax({
   
               url:"WorksideAjax.php",
               method: "POST",
               data: data_js,
               cache: false,
               contentType: false,
               processData: false,
               dataType: "json",
           success: function(respone){

               console.log("respone",respone["side_name"]);
               
               $("#editWorkside").val(respone["side_name"]);
               $("#id_Workside").val(respone["id"]);
   
           }
       
       });
      
      
      });


$(".dataTables").on("click", ".btnDeleteWorkside", function(){

    var idWorkside = $(this).attr("idWorkside");   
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

           window.location ="index.php?route=workside&idWorkside="+idWorkside;
       }

   })

});
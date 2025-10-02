
$(".dataTables").on("click", ".btnEditSubject", function(){

       var idSubject = $(this).attr('idSubject');
       console.log("id",idSubject);
       var data = new FormData();

       data.append("idSubject",idSubject);
   
           $.ajax({
   
               url:"SubjectAjax.php",
               method: "POST",
               data: data,
               cache: false,
               contentType: false,
               processData: false,
               dataType: "json",
           success: function(respone){

               console.log("respone",respone["id"]);
               
               $("#editSubject").val(respone["et_subjectName"]);
               $("#id_Subject").val(respone["id"]);
   
           }
       
       });
      
      
      });


/*=============================================
DELETE USER
=============================================*/
$(".dataTables").on("click", ".btnDeleteSubject", function(){


    var idSubject = $(this).attr("idSubject");   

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

           window.location ="index.php?route=subjob&idSubject="+idSubject;
       }

   })

});
$(".newPhoto").change(function(){


    var images = this.files[0];


    // console.log(images);

    if(images["type"] != "image/jpeg"  && images["type"] != "image/png"){

        $(".newPhoto").val("");

        swal({
            title: "Error uploading image File",
            text: "The Image must be input type JPG or PNG !",
            type: "error",
            confirmButtonText: "Close"
          });

    }else if(images["size"] > 2000000){

        $(".newPhoto").val("");

        swal({
            title: "Error uploading image Size",
            text: "The Image must be input Maximum Upload Image 2MB",
            type: "error",
            confirmButtonText: "Close"
          });


    }else{

        var dataImages = new FileReader;
        dataImages.readAsDataURL(images);

        $(dataImages).on("load",function(event){

            var routeImages = event.target.result;

            $("#viewImages").attr("src",routeImages);
        })
    }



});

$('.DatasTableStaff').DataTable({
    "ajax": "StaffDataAjax.php",
    "deferRender": true,
	"retrieve": true,
	"processing": true,
    "responsive": true,

    "language": {
        "sProcessing":"Processing ...",
        "sLengthMenu":"បង្ហាញ _MENU_ ទិន្នន័យ",
        "sZeroRecords":"No results found",
        "sEmptyTable":"គ្មានទិន្នន័យ.....!",
        "sInfo":"បង្ហាញ ទិន្នន័យ ចាប់ពី _START_ ទៅ  _END_ ដល់  ទិន្នន័យទាំងអស់មាន _TOTAL_",
        "sInfoEmpty":"បង្ហាញ ទិន្នន័យ ចាប់ពី 0 ទៅ 0 ដល់ ទិន្នន័យទាំងអស់មាន  0",
        "sInfoFiltered":"(filtering a total of _MAX_ records)",
        "sInfoPostFix":"",
        "sSearch":"ស្វែងរក​:",
        "sUrl":"",
        "sInfoThousands":",",
        "sLoadingRecords":"Loading ...",
        "oPaginate": {
            // "sFirst":"First",
            // "sLast":"Last",
            "sNext":"ទៅមុខ",
            "sPrevious":"ត្រលប់"
        },
        "oAria": {
            "sSortAscending": ": Activate to sort the column in ascending order",
            "sSortDescending": ": Activate to sort the column in descending order"
        }

    }
    

});




/*=============================================
ACTIVATE USER
=============================================*/

$(".DatasTableStaff tbody ").on("click","button.btnActivate",function(){
 
    var idStaff = $(this).attr("idStaff");
    var statusStaff =$(this).attr("statusStaff");

  

    var datas = new FormData();

    datas.append("activeId",idStaff);
    datas.append("activeUser",statusStaff);

    $.ajax({

        url:"StaffAjax.php",
        method: "POST",
        data: datas,
        cache: false,
        contentType: false,
        processData: false,

    success: function(respone){

            
        }
    
    })
    
    if(statusStaff == 2){

        $(this).removeClass('btn-success');
        $(this).addClass('btn-danger');
        $(this).html('Disable');
        $(this).attr('statusStaff',1);
        

    }else{

        $(this).addClass('btn-success');
        $(this).removeClass('btn-danger');
        $(this).html('Actived');
        $(this).attr('statusStaff',2);

    }
   
});

$(".DatasTableStaff tbody ").on("click","button.btnEditStaff",function(){

    var idStaff = $(this).attr("idStaff");

    var datas = new FormData();
    datas.append("idStaff",idStaff);
    $.ajax({

        url:"StaffAjax.php",
        method: "POST",
        data: datas,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function(respone){
        
    
        var dataPostion = new FormData();
        dataPostion.append("idPosition",respone["position_id"]);

        $.ajax({

            url:"PositionAjax.php",
            method: "POST",
            data: dataPostion,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function(respone){
       

            $("#editPosition").val(respone["id"]);
            $("#editPosition").html(respone["et_postionName"]);
     
            }
            
        });
        var dataWorkSide = new FormData();
        dataWorkSide.append("idWorkside",respone["workside_id"]);

        $.ajax({

            url:"WorksideAjax.php",
            method: "POST",
            data: dataWorkSide,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function(respone){
         
    
            $("#editWorkside").val(respone["id"]);
            $("#editWorkside").html(respone["side_name"]);
     
            }
            
        });

            $("#editIdCard").val(respone["id_card"]);
            $("#editStaff").val(respone["staff_name"]);
            $("#curr_pass").val(respone["password"]);
            $("#editDate_of_birth").val(respone["date_of_brith"]);

            $("#editGender").html(respone["gender"]);
            $("#editGender").val(respone["gender"]);

            $("#editEmail").val(respone["email"]);
            $("#editPhone").val(respone["phone"]);
            $("#editUsername").val(respone["username"]);

            $("#editCity").html(respone["city"]);
            $("#editAddress").val(respone["address"]);
            $("#currPhoto").val(respone["photo"]);

            
            
            if(respone["photo"] != ""){    

                $("#editViewImages").attr("src",respone["photo"]);

			}
    
    
        }


        
    })
    
        
});


    $(".DatasTableStaff tbody ").on("click","button.btnShowStaff",function(){

        var idStaff = $(this).attr("idStaff");
        var datas = new FormData();
        datas.append("idStaff",idStaff);
        $.ajax({
    
            url:"StaffAjax.php",
            method: "POST",
            data: datas,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function(respone){
            
        
                // console.log("Show Data:",respone["position_id"]);
        
            var dataPostion = new FormData();
            dataPostion.append("idPosition",respone["position_id"]);
    
            $.ajax({
    
                url:"PositionAjax.php",
                method: "POST",
                data: dataPostion,
                cache: false,
                contentType: false,
                processData: false,
                dataType: "json",
                success: function(respone){
           
        
                $("#showPosition").val(respone["id"]);
                $("#showPosition").html(respone["et_postionName"]);
         
                }
                
            });
            var dataWorkSide = new FormData();
            dataWorkSide.append("idWorkside",respone["workside_id"]);
    
            $.ajax({
    
                url:"WorksideAjax.php",
                method: "POST",
                data: dataWorkSide,
                cache: false,
                contentType: false,
                processData: false,
                dataType: "json",
                success: function(respone){
              
                $("#showWorksides").val(respone["side_name"]);
         
                }
                
            });
    

                $("#showIdCard").val(respone["id_card"]);
                $("#showStaffName").html(respone["staff_name"]);
            
                $("#showDBO").val(respone["date_of_brith"]);
    
                $("#editGender").html(respone["gender"]);
                $("#editGender").val(respone["gender"]);
    
                $("#showEmail").val(respone["email"]);
                $("#showPhone").val(respone["phone"]);

                $("#showGender").val(respone["gender"]);
               
                $("#showCity").html(respone["city"]);
                $("#showCity").val(respone["city"]);
                $("#showAddress").val(respone["address"]);
                $("#currPhoto").val(respone["photo"]);
                
                if(respone["photo"] != ""){    
    
                    $("#showViewImages").attr("src",respone["photo"]);
    
                }
        
        
            }
    
    
            
        })
        
    });
    
    $(".DatasTableStaff tbody ").on("click","button.btnChangePass",function(){


            var idStaff = $(this).attr("idStaff");
        
            var datas = new FormData();
            datas.append("idStaff",idStaff);
            $.ajax({
        
                url:"StaffAjax.php",
                method: "POST",
                data: datas,
                cache: false,
                contentType: false,
                processData: false,
                dataType: "json",
                success: function(respone){       
        
                    $("#changeIdCard").val(respone["id_card"]);
                    $("#changeUser").val(respone["username"]);

                    $("#changeLavel").val(respone["profile_lavel"]);
                    $("#changeLavel").html(respone["profile_lavel"]);

                    $("#change_profile").val(respone["profile_lavel"]);
                    $("#change_profile").html(respone["profile_lavel"]);

                    $("#curr_password").val(respone["password"]);

                    $("#changeStaffName").html(respone["staff_name"]);
  
                    $("#currPhoto").val(respone["photo"]);
                    
                    if(respone["photo"] != ""){    
        
                        $("#changeViewImages").attr("src",respone["photo"]);
        
                    }
            
                }        
                
            })
 });

$("#newUsername").change(function(){

    $(".alert").remove();

    var username = $(this).val();
    var datas = new FormData();

    datas.append("validateUsername",username);


    $.ajax({

        url:"StaffAjax.php",
        method: "POST",
        data: datas,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
    success: function(respone){

        if(respone){

            $("#newUsername").parent().after('<div class="alert alert-danger">This user already exists in the database !</div>');
            $("#newUsername").val("");

        }

       
    }

    })
});
/*=============================================
DELETE USER
=============================================*/
$(".DatasTableStaff ").on("click", ".btnDeleteStaff", function(){
    var idStaff = $(this).attr("idStaff");
    var StaffPhoto = $(this).attr("StaffPhoto");
    var StaffUser = $(this).attr("StaffUser");

    swal({
        title: 'Delete This User?',
        text: "If it is not, you can cancel the action!",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancel',
        confirmButtonText: 'Yes, deleted user!'
    }).then(function (result){
        if(result.value){

            window.location ="index.php?route=staff&idStaff="+idStaff+"&StaffUser="+StaffUser+"&StaffPhoto="+StaffPhoto;
        }

    })

})
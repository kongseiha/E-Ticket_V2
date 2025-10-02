/*=============================================
Data Table Ajax Eticket 
=============================================*/

$('.dataDashTables').DataTable({
    "responsive": true,
    "language": {
        "sProcessing":"Processing ...",
        "sZeroRecords":"No results found",
        "sLengthMenu":"បង្ហាញ _MENU_ ទិន្នន័យ",
        "sEmptyTable":"គ្មានទិន្នន័យ.....!",
        "sInfo":"ចាប់ពី _START_ ទៅ  _END_ ដល់  ទិន្នន័យទាំងអស់មាន _TOTAL_",
        "sInfoEmpty":"ចាប់ពី 0 ទៅ 0 ដល់ ទិន្នន័យទាំងអស់មាន  0",
        "sInfoFiltered":"(filtering a total of _MAX_ records)",
        "sInfoPostFix":"",
        "sSearch":"ស្វែងរក :",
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

 
  $('.datepicker').flatpickr(

    {
        dateFormat: "d-m-Y",
    }
  );

  $('.time-picker').flatpickr({
    enableTime: true,
    noCalendar: true,
    dateFormat: 'h:i K'
});

$('.DataDash').DataTable({
    "ajax": "DashDataAjax.php",
    "deferRender": true,
    "retrieve": true,
    "processing": true,
    "responsive": true,
    "suppressWarnings": false,
    "language": {
        "sProcessing":"Data Processing ...",
        "sLengthMenu":"បង្ហាញ _MENU_ ទិន្នន័យ",
        "sZeroRecords":"No results found",
        "sEmptyTable":"គ្មានទិន្នន័យ.....!",
        "sInfo":"ចាប់ពី _START_ ទៅ  _END_ ដល់  ទិន្នន័យទាំងអស់មាន _TOTAL_",
        "sInfoEmpty":"ចាប់ពី 0 ទៅ 0 ដល់ ទិន្នន័យទាំងអស់មាន  0",
        "sInfoFiltered":"(filtering a total of _MAX_ records)",
        "sInfoPostFix":"",
        "sSearch":"ស្វែងរក :",
        "sUrl":"",
        "sInfoThousands":",",
        "sLoadingRecords":"Loading ...",
        "oPaginate": {
            "sFirst":"First",
            "sLast":"Last",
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
End Data Table 
=============================================*/

/*=============================================
** Start Proccess Eticket **
=============================================*/

$(".dataDashTables tbody ").on("click","button.btnProccess",function(){
 
    var idEticket = $(this).attr("idEticket");
    var etStaff = $(this).attr("etStaff");
  
    var joblavel = $(this).attr("joblavel");
    var status = $(this).attr("status");
  
      var datas = new FormData();
      datas.append("idEticket",idEticket);
      datas.append("etStaff",etStaff);
      datas.append("joblavel",joblavel);
      datas.append("status",status);
  
      $.ajax({
  
          url:"EticketAjax.php",
          method: "POST",
          data: datas,
          cache: false,
          contentType: false,
          processData: false,
  
      success: function(respone){
       
        swal({
          title: "You are proccessing",
          type: "success",
          confirmButtonText: "Close"
  
       }).then(function(result) {
          if (result.value) {
  
              window.location = "eticket";
  
          }
    });
          }
      
      });
  
   
  });
  
  /*=============================================
  ** End Proccess Eticket **
  =============================================*/
  
  /*=============================================
  ** Disable Pending Case Eticket **
  =============================================*/
  
  $("#issued_active").change(function(){
    $("#newPending").prop('readonly', true); 
    $("#newPending").css('background-color', '#EBEBE4');
  });
  
  /*=============================================
  ** Enable Pending Case Eticket **
  =============================================*/
  
  $("#issued_pending").change(function(){
    $("#newPending").prop('readonly', false);
    $("#newPending").prop('required', true);
    $("#newPending").css('background-color', '#FFFFFF');
  });
  
    
  /*=============================================
  ** Start Eticket Issued Tracking View **
  =============================================*/
  $(".dataDashTables tbody ").on("click","button.btnTrackingEticket",function(){
  
    /*=============================================
  Top Main Get data from et_issued
  =============================================*/
    var EticketNumber = $(this).attr("EticketNumber");
    var data = new FormData();
    data.append("EticketNumber",EticketNumber);
  
    $.ajax({
      url:"EticketAjax.php",
      method: "POST",
      data: data,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
  
  /*=============================================
  Main Respone Eticket Issed Tracking 
  =============================================*/
  
  success: function(respone){
   
      /*=============================================
  Sub Show Proccess By ajax Eticket date  tiime proccess by
  =============================================*/
  
    var EticketNumberPro = respone["ticket_number"];
    var dataProccess = new FormData();
    dataProccess.append("EticketNumberPro",EticketNumberPro);
  
    $.ajax({
      url:"ProccesAjax.php",
        method: "POST",
        data: dataProccess,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
  
  success: function(respone){
  
  var tempDate = new Date(respone["create_date"]);
  var formattedPro_Date = [tempDate.getDate(),tempDate.getMonth() + 1, tempDate.getFullYear()].join('-');
  var formattedPro_Time = [tempDate.getHours(), tempDate.getMinutes(),tempDate.getSeconds()].join(':');
  
  $("#pro_date").html(formattedPro_Date);
  $("#pro_time").html(formattedPro_Time);
  
       /*=============================================
  Sub in Sub Proccess, get who proccess get from et_proccess
  =============================================*/
  var dataStaffPro = new FormData();
  dataStaffPro.append("idStaff",respone["proccess_by"]);
  
  $.ajax({
  
      url:"StaffAjax.php",
      method: "POST",
      data: dataStaffPro,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
  
  success: function(respone){
  
      $("#pro_staff").html(respone["staff_name"]);
      $("#staff_InfoPro").html(respone["staff_name"]);
      // console.log("result",respone["staff_name"]);
  
      }
      
  });
  
  }
  });
  
  /*=============================================
  End sub Proccess
  =============================================*/
  
     /*=============================================
  Sub Show Create By who get from et_issed
  =============================================*/
  
    var dataStaff = new FormData();
    dataStaff.append("idStaff",respone["process_by"]);
    $.ajax({
  
        url:"StaffAjax.php",
        method: "POST",
        data: dataStaff,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function(respone){
  
        $("#issStaff").html(respone["staff_name"]);
  
        }
        
    });
    /*=============================================
  End Sub Show Create By
  =============================================*/
  
       /*=============================================
  Sub Show Working Side get from et_workside
  =============================================*/
    var dataWorkSide = new FormData();
    dataWorkSide.append("idWorkside",respone["work_side"]);
      
    $.ajax({
        url:"WorksideAjax.php",
        method: "POST",
        data: dataWorkSide,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function(respone){
       
        $("#issLocation").html(respone["side_name"]);
  
        }
        
    });
        /*=============================================
  End Sub Show Working Side 
  =============================================*/
  
       /*=============================================
  Sub Show Subject ajax Eticket get From et_subject
  =============================================*/
    var dataSubject = new FormData();
    dataSubject.append("idSubject",respone["subject_job"]);
      
    $.ajax({
        url:"SubjectAjax.php",
        method: "POST",
        data: dataSubject,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function(respone){
       
        $("#issSubject").html(respone["et_subjectName"]);
  
  
        }
        
    });
  
     /*=============================================
  End Sub Show Subject 
  =============================================*/
  
   /*=============================================
  In Main Sub get from et_issued 
  =============================================*/
   
    $("#EticketNumber").html(respone["ticket_number"]);
    $("#issRoom").html(respone["location"]);
    $("#issRoom").html(respone["location"]);
    $("#issRoot_case").html(respone["root_case"]);
    $("#issDescription").html(respone["description"]);
    $("#issPending").html(respone["pending"]);
    $("#getProccess").html(respone["proccess_status"]);
  
    var tempDate = new Date(respone["Issued_data"]);
    var formattedsulPro_Date = [tempDate.getDate(),tempDate.getMonth() + 1, tempDate.getFullYear()].join('-');
      $("#issDate").html(formattedsulPro_Date);
      $("#issTime").html(respone["Issued_time"]);
  
    /*=============================================
  In Main Sub Format priority 
  =============================================*/
    let Et_Priority = respone["priority"];
    
    if(Et_Priority == 1){
  
      $("#issPriority").html("Normal");
  
    }else if(Et_Priority == 2){
      
      $("#issPriority").html("Medium");
  
    }else if(Et_Priority == 3){
      
      $("#issPriority").html("High");
    }
  
  
    /*=============================================
  In Main Sub Format status ajax Eticket 
  =============================================*/
  
    let Et_Status = respone["status"];
  
    if(Et_Status == 1){
  
      $("#issStatus").html("Actived");
  
    }else if(Et_Status == 2){
      
      $("#issStatus").html("Pedning");
  
    }else if(Et_Status == 3){
      
      $("#issStatus").html("Cloed");
    }
  
  
      }
  
  })
  /*=============================================
  End Top Main Sub 
  =============================================*/
  
  })
  /*=============================================
  ** End  Etciket Issued Tracking View ** 
  =============================================*/
  
  /*=============================================
  ** Start Eticket Soluation Tracking View **
  =============================================*/
  $(".dataDashTables tbody ").on("click","button.btnSulTrackingEticket",function(){
  
    /*=============================================
  Top Main Soluation 
  =============================================*/
  
    var EticketNumber = $(this).attr("EticketNumber");
    var data = new FormData();
    data.append("EticketNumber",EticketNumber);
  
    $.ajax({
      url:"EticketAjax.php",
      method: "POST",
      data: data,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
  
  success: function(respone){
  
      /*=============================================
  Sub Show Proccess By get from et_porccess Soluation
  =============================================*/
  
    var EticketNumberPro = respone["ticket_number"];
    var dataProccess = new FormData();
    dataProccess.append("EticketNumberPro",EticketNumberPro);
  
    $.ajax({
      url:"ProccesAjax.php",
        method: "POST",
        data: dataProccess,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
  
  success: function(respone){
  
  var tempDate = new Date(respone["create_date"]);
  var formattedsulPro_Date = [tempDate.getDate(),tempDate.getMonth() + 1, tempDate.getFullYear()].join('-');
  var formattedsulPro_Time = [tempDate.getHours(), tempDate.getMinutes(),tempDate.getSeconds()].join(':');
  
  $("#pro_SulDate").html(formattedsulPro_Date);
  $("#pro_SulTime").html(formattedsulPro_Time);
  
  
  
       /*=============================================
  Sub in Sub Proccess by get from et_proccess , who with Soluation
  =============================================*/
  var dataStaffSulPro = new FormData();
  dataStaffSulPro.append("idStaff",respone["proccess_by"]);
  
  $.ajax({
  
      url:"StaffAjax.php",
      method: "POST",
      data: dataStaffSulPro,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
  
  success: function(respone){
  
      $("#sulpro_staff").html(respone["staff_name"]);
  
      }
      
  });
  
  }
  });
    /*=============================================
  End Sub Show Proccess 
  =============================================*/
  
     /*=============================================
  Sub Show Create By who get from et_issued 
  =============================================*/
  
  var dataSulStaff = new FormData();
  dataSulStaff.append("idStaff",respone["process_by"]);
  $.ajax({
  
      url:"StaffAjax.php",
      method: "POST",
      data: dataSulStaff,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function(respone){
  
      $("#sulissStaff").html(respone["staff_name"]);
  
      }
      
      
  });
    /*=============================================
  End Sub Show Create By 
  =============================================*/
  
       /*=============================================
  Sub Show Working Side get from et_workingside
  =============================================*/
    var dataWorkSide = new FormData();
    dataWorkSide.append("idWorkside",respone["work_side"]);
      
    $.ajax({
        url:"WorksideAjax.php",
        method: "POST",
        data: dataWorkSide,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function(respone){
       
        $("#sulissLocation").html(respone["side_name"]);
  
        }
        
    });
        /*=============================================
  End Sub Show Working Side 
  =============================================*/
  
       /*=============================================
  Sub Show Subject get from et_subject with Issued
  =============================================*/
    var dataSubject = new FormData();
    dataSubject.append("idSubject",respone["subject_job"]);
      
    $.ajax({
        url:"SubjectAjax.php",
        method: "POST",
        data: dataSubject,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function(respone){
       
        $("#sulissSubject").html(respone["et_subjectName"]);
  
        }
        
    });
     /*=============================================
  End Sub Show Subject
  =============================================*/
  
    /*=============================================
  ** Start Main 2 Soluation get from et_soluation
  =============================================*/
    var dataSulEticketNumber = new FormData();
    dataSulEticketNumber.append("SulEticketNumber",respone["ticket_number"]);
  
    $.ajax({
      url:"EticketAjax.php",
      method: "POST",
      data: dataSulEticketNumber,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function(respone){
     
    $("#sulSolution").html(respone["solution"]);
    $("#sulDesc").html(respone["description"]);  
  
  var tempDate = new Date(respone["solved_data"]);
  var formattedsulPro_Date = [tempDate.getDate(),tempDate.getMonth() + 1, tempDate.getFullYear()].join('-');
  $("#sul_SolvedDate").html(formattedsulPro_Date);
  
  $("#sul_SolvedTime").html(respone["solved_time"]);
  
  
     /*=============================================
  Sub to Sub Show Solved by with who get from et_Soluation 
  =============================================*/
  var dataSolvedStaff = new FormData();
  dataSolvedStaff.append("idStaff",respone["solved_by"]);
  $.ajax({
  
      url:"StaffAjax.php",
      method: "POST",
      data: dataSolvedStaff,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function(respone){
  
      $("#sulSolvedStaff").html(respone["staff_name"]);
  
      }
      
      
  });
  
   /*=============================================
  End Sub to Sub Show Solved by with who 
  =============================================*/
  
      }
      
  });
     /*=============================================
  ** End SStart Main 2 Soluation **  
  =============================================*/
  
  
   /*=============================================
  In Main Sub get from et_issued  wiht Soluation
  =============================================*/
   
    $("#sulEticketNumber").html(respone["ticket_number"]);
    $("#sulissRoom").html(respone["location"]);
  
    $("#sulissRoot_case").html(respone["root_case"]);
    $("#sulissDescription").html(respone["description"]);
    $("#sulgetProccess").html(respone["proccess_status"]);
  
  
  var tempDate = new Date(respone["Issued_data"]);
  var formattedsulPro_Date = [tempDate.getDate(),tempDate.getMonth() + 1, tempDate.getFullYear()].join('-');
  
  
  $("#sul_CreateDate").html(formattedsulPro_Date);
  $("#sul_CreateTime").html(respone["Issued_time"]);
   
  
    /*=============================================
  In Main Sub Format priority get from et_issued  wiht Soluation
  =============================================*/
    let Et_Priority = respone["priority"];
    
    if(Et_Priority == 1){
  
      $("#sulissPriority").html("Normal");
  
    }else if(Et_Priority == 2){
      
      $("#sulissPriority").html("Medium");
  
    }else if(Et_Priority == 3){
      
      $("#sulissPriority").html("High");
    }
  
  
    /*=============================================
  In Main Sub  Main Format status get from et_issued  wiht Soluation
  =============================================*/
  
    let Et_Status = respone["status"];
  
    if(Et_Status == 1){
  
      $("#sulissStatus").html("Actived");
  
    }else if(Et_Status == 2){
      
      $("#sulissStatus").html("Pedning");
  
    }else if(Et_Status == 3){
      
      $("#sulissStatus").html("Cloed");
    }
    
  
  
      }
  
  })
    /*=============================================
  End Top Main Soluation 
  =============================================*/
  
  })
  
    /*=============================================
  ** End ticket Soluation Tracking View **
  =============================================*/
  
  /*=============================================
  Start Edit Soluation E-Ticketing 
  =============================================*/
  $(".dataDashTables tbody ").on("click","button.btnEditEticket",function(){
  
      /*=============================================
  Top Main Edit Soluation 
  =============================================*/
      var editEticketNumber = $(this).attr("editEticket");
      var data = new FormData();
      data.append("editEticketNumber",editEticketNumber);
  
      $.ajax({
        url:"EticketAjax.php",
        method: "POST",
        data: data,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
    
    success: function(respone){
  
      $("#sulNumber").val(respone["ticket_number"]);
      $("#sulRoomNumber").val(respone["location"]);
      $("#sulRootCase").val(respone["root_case"]);
      $("#sulDescription").val(respone["description"]);
  
      $("#sulPending").html(respone["pending"]);
    
      let sul_priority = respone["priority"];
  
      if(sul_priority == 1){
    
        $('#sul_priority1').prop('checked', true);
    
      }else if(sul_priority == 2){
  
        $('#sul_priority2').prop('checked', true);
    
      }else if(sul_priority == 3){
        
        $('#sul_priority3').prop('checked', true);
      }
  
      
      let sul_Status = respone["status"];
      
  
      if(sul_Status == 1){
    
        $('#sul_sta_3').prop('checked', true);
  
        $("#sul_Desc").prop('readonly', false); 
        $("#sul_Desc").css('background-color', '#FFFFFF');
  
        $("#sul_Sol").prop('readonly', false); 
        $("#sul_Sol").css('background-color', '#FFFFFF');
  
        $("#sul_time").prop('disabled', false); 
        $("#sul_time").css('background-color', '#FFFFFF');
  
        $("#sul_date").prop('disabled', false); 
        $("#sul_date").css('background-color', '#FFFFFF');
  
        $("#sulPending").prop('readonly', true); 
        $("#sulPending").css('background-color', '#EBEBE4');
      
       
    
      }else if(sul_Status == 2){
  
        $('#sul_sta_2').prop('checked', true);
  
        $("#sul_Desc").prop('readonly', true); 
        $("#sul_Desc").css('background-color', '#EBEBE4');
  
        $("#sul_Sol").prop('readonly', true); 
        $("#sul_Sol").css('background-color', '#EBEBE4');
  
        $("#sul_time").prop('disabled', true); 
        $("#sul_time").css('background-color', '#EBEBE4');
  
        $("#sul_date").prop('disabled', true); 
        $("#sul_date").css('background-color', '#EBEBE4');
  
        $("#sulPending").prop('readonly', false); 
        $("#sulPending").css('background-color', '#FFFFFF');
    
      }else{
  
  
      }
  
      $("#sul_sta_2").change(function(){
  
        $("#sul_Desc").prop('readonly', true); 
        $("#sul_Desc").css('background-color', '#EBEBE4');
  
        $("#sul_Sol").prop('readonly', true); 
        $("#sul_Sol").css('background-color', '#EBEBE4');
  
        $("#sul_time").prop('disabled', true); 
        $("#sul_time").css('background-color', '#EBEBE4');
  
        $("#sul_date").prop('disabled', true); 
        $("#sul_date").css('background-color', '#EBEBE4');
  
        $("#sulPending").prop('readonly', false); 
        $("#sulPending").css('background-color', '#FFFFFF');
        
      });
  
      $("#sul_sta_3").change(function(){
  
        $("#sul_Desc").prop('readonly', false); 
        $("#sul_Desc").css('background-color', '#FFFFFF');
  
        $("#sul_Sol").prop('readonly', false); 
        $("#sul_Sol").css('background-color', '#FFFFFF');
  
        $("#sul_time").prop('disabled', false); 
        $("#sul_time").css('background-color', '#FFFFFF');
  
        $("#sul_date").prop('disabled', false); 
        $("#sul_date").css('background-color', '#FFFFFF');
  
        $("#sulPending").prop('readonly', true); 
        $("#sulPending").css('background-color', '#EBEBE4');
        
      });
    
           /*=============================================
  Sub Show Subject ajax Eticket 
  =============================================*/
    var dataSulSubject = new FormData();
    dataSulSubject.append("idSubject",respone["subject_job"]);
      
    $.ajax({
        url:"SubjectAjax.php",
        method: "POST",
        data: dataSulSubject,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function(respone){
       
        $("#sulSubject").val(respone["et_subjectName"]);
        $("#sulSubject_id").val(respone["id"]);
  
  
        }
        
    });
         /*=============================================
  Sub Show Working Side  ajax Eticket 
  =============================================*/
  var dataSulWorkSide = new FormData();
  dataSulWorkSide.append("idWorkside",respone["work_side"]);
    
  $.ajax({
      url:"WorksideAjax.php",
      method: "POST",
      data: dataSulWorkSide,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function(respone){
     
      $("#sulLocation").val(respone["side_name"]);
      $("#sulLocation_id").val(respone["id"]);
  
      }
      
  });
  
  
    }
  
  })
  
  
  
  });

//   *=============================================
// ** Start Eticket Issued Tracking View **
// =============================================*/
$(".dataDashTables tbody ").on("click","button.btnTrackingEticket",function(){

  /*=============================================
Top Main Get data from et_issued
=============================================*/


var  StaffInfo = $(this).attr("StaffInfo");
var data = new FormData();
data.append("StaffInfo",StaffInfo);

$.ajax({
  url:"EticketAjax.php",
  method: "POST",
  data: data,
  cache: false,
  contentType: false,
  processData: false,
  dataType: "json",

/*=============================================
Main Respone Eticket Issed Tracking 
=============================================*/

success: function(respone){


// console.log("show Info",respone);
  var dataStaffGraph = new FormData();
  dataStaffGraph.append("idStaffGraph",respone["solved_by"]);



  $.ajax({
  
    url:"EticketAjax.php",
    method: "POST",
    data: dataStaffGraph,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",

success: function(respone){

  // console.log(respone);
 


    }
    
});

  var dataStaffDone = new FormData();
  dataStaffDone.append("idStaff",respone["solved_by"]);
  
  $.ajax({
  
      url:"StaffAjax.php",
      method: "POST",
      data: dataStaffDone,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
  
  success: function(respone){
  
      $("#staff_NameDone").html(respone["staff_name"]);
      $("#staff_PhoneDone").html(respone["phone"]);
      $("#staff_ImagesDone").attr("src",respone["photo"]);
      var dataPostionDone = new FormData();
      dataPostionDone.append("idPosition",respone["position_id"]);

      $.ajax({

          url:"PositionAjax.php",
          method: "POST",
          data: dataPostionDone,
          cache: false,
          contentType: false,
          processData: false,
          dataType: "json",
          success: function(respone){
     
          $("#staff_PostionDone").html(respone["et_postionName"]);
   
          }
          
      });

      
  
      }
      
  });

  
}

});
// var  StaffInfo = $(this).attr("StaffInfo");
// console.log("Resrul",StaffInfo);

  var EticketNumber = $(this).attr("EticketNumber");
  var data = new FormData();
  data.append("EticketNumber",EticketNumber);

  $.ajax({
    url:"EticketAjax.php",
    method: "POST",
    data: data,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",

/*=============================================
Main Respone Eticket Issed Tracking 
=============================================*/

success: function(respone){
 
    /*=============================================
Sub Show Proccess By ajax Eticket date  tiime proccess by
=============================================*/

  var EticketNumberPro = respone["ticket_number"];
  var dataProccess = new FormData();
  dataProccess.append("EticketNumberPro",EticketNumberPro);

  $.ajax({
    url:"ProccesAjax.php",
      method: "POST",
      data: dataProccess,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",

success: function(respone){

var tempDate = new Date(respone["create_date"]);
var formattedPro_Date = [tempDate.getDate(),tempDate.getMonth() + 1, tempDate.getFullYear()].join('-');
var formattedPro_Time = [tempDate.getHours(), tempDate.getMinutes(),tempDate.getSeconds()].join(':');

$("#pro_date").html(formattedPro_Date);
$("#pro_time").html(formattedPro_Time);

     /*=============================================
Sub in Sub Proccess, get who proccess get from et_proccess
=============================================*/
var dataStaffPro = new FormData();
dataStaffPro.append("idStaff",respone["proccess_by"]);

$.ajax({

    url:"StaffAjax.php",
    method: "POST",
    data: dataStaffPro,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",

success: function(respone){

    $("#pro_staff").html(respone["staff_name"]);

    }
    
});

}
});

/*=============================================
End sub Proccess
=============================================*/

   /*=============================================
Sub Show Create By who get from et_issed
=============================================*/

  var dataStaff = new FormData();
  dataStaff.append("idStaff",respone["process_by"]);
  $.ajax({

      url:"StaffAjax.php",
      method: "POST",
      data: dataStaff,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function(respone){

      $("#issStaff").html(respone["staff_name"]);

      }
      
  });
  /*=============================================
End Sub Show Create By
=============================================*/

     /*=============================================
Sub Show Working Side get from et_workside
=============================================*/
  var dataWorkSide = new FormData();
  dataWorkSide.append("idWorkside",respone["work_side"]);
    
  $.ajax({
      url:"WorksideAjax.php",
      method: "POST",
      data: dataWorkSide,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function(respone){
     
      $("#issLocation").html(respone["side_name"]);

      }
      
  });
      /*=============================================
End Sub Show Working Side 
=============================================*/

     /*=============================================
Sub Show Subject ajax Eticket get From et_subject
=============================================*/
  var dataSubject = new FormData();
  dataSubject.append("idSubject",respone["subject_job"]);
    
  $.ajax({
      url:"SubjectAjax.php",
      method: "POST",
      data: dataSubject,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function(respone){
     
      $("#issSubject").html(respone["et_subjectName"]);


      }
      
  });

   /*=============================================
End Sub Show Subject 
=============================================*/

 /*=============================================
In Main Sub get from et_issued 
=============================================*/
 
  $("#EticketNumber").html(respone["ticket_number"]);
  $("#issRoom").html(respone["location"]);
  $("#issRoom").html(respone["location"]);
  $("#issRoot_case").html(respone["root_case"]);
  $("#issDescription").html(respone["description"]);
  $("#issPending").html(respone["pending"]);
  $("#getProccess").html(respone["proccess_status"]);

  var tempDate = new Date(respone["Issued_data"]);
  var formattedsulPro_Date = [tempDate.getDate(),tempDate.getMonth() + 1, tempDate.getFullYear()].join('-');
    $("#issDate").html(formattedsulPro_Date);
    $("#issTime").html(respone["Issued_time"]);

  /*=============================================
In Main Sub Format priority 
=============================================*/
  let Et_Priority = respone["priority"];
  
  if(Et_Priority == 1){

    $("#issPriority").html("Normal");

  }else if(Et_Priority == 2){
    
    $("#issPriority").html("Medium");

  }else if(Et_Priority == 3){
    
    $("#issPriority").html("High");
  }


  /*=============================================
In Main Sub Format status ajax Eticket 
=============================================*/

  let Et_Status = respone["status"];

  if(Et_Status == 1){

    $("#issStatus").html("Actived");

  }else if(Et_Status == 2){
    
    $("#issStatus").html("Pedning");

  }else if(Et_Status == 3){
    
    $("#issStatus").html("Cloed");
  }


    }

})
/*=============================================
End Top Main Sub 
=============================================*/

})
/*=============================================
** End  Etciket Issued Tracking View ** 
=============================================*/



  
  
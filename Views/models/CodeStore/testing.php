
static public function ctrChangePassword(){


if(isset($_POST["new_password"])){

    if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["new_password"]) &&
    preg_match('/^[a-zA-Z0-9]+$/', $_POST["new_confirm"])){

     $table = "et_staff";

     $curr_Encrypt = crypt($_POST["curr_password"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
     $old_Encrypt = crypt($_POST["old_password"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
     $newPass_Encrypt = crypt($_POST["new_password"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
     $newConfirm_Encrypt = crypt($_POST["new_confirm"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

     if($old_Encrypt  ==  $curr_Encrypt){

        if($newPass_Encrypt == $newConfirm_Encrypt){

            $data = array(

            "password"=>$newPass_Encrypt);


            $respone = staffsModel::mdlUpdateStaff($table,$data);
    
            if($respone  == "ok"){


                echo '<script>

                swal({

                    type: "success",
                    title: "Update Staff Successfully !",
                    showConfirmButton: true,
                    confirmButtonText: "Close"

                }).then(function(result){

                    if(result.value){
                    
                        window.location = "staff";

                    }

                });
            

            </script>';
        



     }else{
        echo '<script>

        swal({

            type: "error",
            title: "Password Incorrect !",
            showConfirmButton: true,
            confirmButtonText: "Close"

        }).then(function(result){

            if(result.value){
            
                window.location = "staff";

            }

        });
    

    </script>';


     }

    }

}else{

    echo '<script>

    swal({

        type: "error",
        title: "Old Password Incorrect !",
        showConfirmButton: true,
        confirmButtonText: "Close"

    }).then(function(result){

        if(result.value){
        
            window.location = "staff";

        }

    });


</script>';

}



}

}

}

$(function () {
    "use strict";
    // chart 1
  
    // chart 2
    // Build the chart
    Highcharts.chart('chart2', {
      chart: {
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie',
        styledMode: false
      },
      credits: {
        enabled: false
      },
      title: {
        text: ''
      },
	
    
      plotOptions: {
        pie: {
          allowPointSelect: false,
          cursor: 'pointer',
          dataLabels: {
            enabled: false
          },
          showInLegend: false
        }
      },
      series: [{
       
        data: [  {
          name: 'TOTAL E-TICKET',
          y: <?php echo $totalEticket?>
        }, {
		 
		  name: 'PENDING E-TICKET',
          y: <?php echo $total_Pending?>
        }, {
			name: 'CLOSED E-TICKET',
          y: <?php echo $total_closed?>
        }, {
			name: 'ACTIVE E-TICKET',
          y: <?php echo $total_Active?>
        }]
      }]
    })
  })
										</script>


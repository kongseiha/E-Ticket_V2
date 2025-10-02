
<?php

class positionsController{


    static public function ctrInsertPosition(){

        if(isset($_POST["newPosition"])){

            if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["newPosition"])){

                $table = "et_position";
                $datas = array("et_postionName"=> $_POST["newPosition"]);
                
                $respone = positionsModel::mdlInsertPosition($table,$datas);
                
                if($respone == "ok"){
 
                 echo '<script>
 
                 swal({
 
                     type: "success",
                     title: "Insert Category Success",
                     showConfirmButton: true,
                     confirmButtonText: "Close"
 
                 }).then(function(result){
 
                     if(result.value){
                     
                         window.location = "position";
 
                     }
 
                 });
             
 
             </script>';
                 
 
                }
            

        }else{

            echo '<script>
 
            swal({

                type: "error",
                title: "Can not Insert Category",
                showConfirmButton: true,
                confirmButtonText: "Close"

            }).then(function(result){

                if(result.value){
                
                    window.location = "category";

                }

            });
        

        </script>';


        }

    }else{


    }


    }

    static public function ctrShowPosition($item,$value){

        $table ="et_position";
        
        $respone = positionsModel::mdlShowPosition($table,$item,$value);


        return $respone;


    }

    static public function ctrEditPosition($item, $value){

        $table = "et_position";

        $respone = positionsModel::mdlShowPosition($table, $item, $value);
    
        return $respone;



    }

    static public function ctrUpdatePosition(){



        if(isset($_POST["editPosition"])){

            if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editPosition"])){

                $table = "et_position";
                $datas = array("et_postionName"=> $_POST["editPosition"],
                                "id"=> $_POST["id_Position"]);
                
                $respone = positionsModel::mdlUpdatePosition($table,$datas);
                
                if($respone == "ok"){
 
                 echo '<script>
 
                 swal({
 
                     type: "success",
                     title: "Update Position Success",
                     showConfirmButton: true,
                     confirmButtonText: "Close"
 
                 }).then(function(result){
 
                     if(result.value){
                     
                         window.location = "position";
 
                     }
 
                 });
             
 
             </script>';
                 
 
                }else{
                    echo '<script>
 
            swal({

                type: "error",
                title: "Update Position Error",
                showConfirmButton: true,
                confirmButtonText: "Close"

            }).then(function(result){

                if(result.value){
                
                    window.location = "position";

                }

            });
        

        </script>';




                }
            }
        }
    }

    static  function ctrDeletePosition(){
        if(isset($_GET["idPosition"])){

                $postion_staff = positionsModel::mdlShowPosition("et_staff","position_id",$_GET["idPosition"],"ASC");
              
                if(!$postion_staff){

        
                $table ="et_position";
                $data = $_GET["idPosition"];
    
                $response = positionsModel::mdlDeletePosition($table, $data);
    
                if($response == "ok"){
    
                    echo'<script>
    
                        swal({
                              type: "success",
                              title: "Position has been deleted!",
                              showConfirmButton: true,
                              confirmButtonText: "Close"
                              }).then(function(result){
                                        if (result.value) {
    
                                        window.location = "position";
    
                                        }
                                    })
    
                        </script>';
                }

            }else{


                echo'<script>
    
                swal({
                      type: "error",
                      title: "Position Already Used! ",
                      text: "Can not delete this Position",
                      showConfirmButton: true,
                      confirmButtonText: "Close"
                      }).then(function(result){
                                if (result.value) {

                                window.location = "position";

                                }
                            })

                </script>';

            }

          
            }
        }
    }
   

?>
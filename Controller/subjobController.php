<?php 


class subjectsController{

    static public function ctrShowSubject($item,$value_2){

        $table ="et_subjectJob";
        
        $respone = subjectsModel::mdlShowSubject($table,$item,$value_2);
     
        
        return $respone;


    }

    static public function ctrEditSubject($item, $value){

        $table = "et_subjectJob";

        $respone = subjectsModel::mdlShowSubject($table, $item, $value);
    
        return $respone;



    }

    static public function ctrInsertSubject(){

        if(isset($_POST["newSubject"])){

            if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["newSubject"])){

                $table = "et_subjectJob";

                $datas = array("et_subjectName"=> $_POST["newSubject"]);
                
                $respone = subjectsModel::mdlInsertSubject($table,$datas);
                
                if($respone == "ok"){
 
                 echo '<script>
 
                 swal({
 
                     type: "success",
                     title: "Insert Subject Success",
                     showConfirmButton: true,
                     confirmButtonText: "Close"
 
                 }).then(function(result){
 
                     if(result.value){
                     
                         window.location = "subjob";
 
                     }
 
                 });
             
 
             </script>';
                 
 
                }
            

        }else{

            echo '<script>
 
            swal({

                type: "error",
                title: "Can not Insert Subject",
                showConfirmButton: true,
                confirmButtonText: "Close"

            }).then(function(result){

                if(result.value){
                
                    window.location = "subjob";

                }

            });
        

        </script>';


        }

    }


    }

    static public function ctrUpdateSubject(){

        if(isset($_POST["editSubject"])){

            if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editSubject"])){

                $table = "et_subjectJob";

                $datas = array("et_subjectName"=> $_POST["editSubject"],
                                "id"=> $_POST["id_Subject"]);
                
                $respone = subjectsModel::mdlUpdateSubject($table,$datas);
                
                if($respone == "ok"){
 
                 echo '<script>
 
                 swal({
 
                     type: "success",
                     title: "Update Subject Success",
                     showConfirmButton: true,
                     confirmButtonText: "Close"
 
                 }).then(function(result){
 
                     if(result.value){
                     
                         window.location = "subjob";
 
                     }
 
                 });
             
 
             </script>';
                 
 
                }else{
                    echo '<script>
 
            swal({

                type: "error",
                title: "Update Subject Error",
                showConfirmButton: true,
                confirmButtonText: "Close"

            }).then(function(result){

                if(result.value){
                
                    window.location = "subjob";

                }

            });
        

        </script>';




                }
            }
        }
    }


    static  function ctrDeleteSubject(){

        if(isset($_GET["idSubject"])){

            $eticket_subject = subjectsModel::mdlShowSubject("et_issued","subject_job",$_GET["idSubject"],"ASC");
        
            if(!$eticket_subject){


                $table ="et_subjectJob";

                $data = $_GET["idSubject"];
    
                $response = subjectsModel::mdlDeleteSubject($table, $data);
    
                if($response == "ok"){
    
                    echo'<script>
    
                        swal({
                              type: "success",
                              title: "Subject has been deleted",
                              showConfirmButton: true,
                              confirmButtonText: "Close"
                              }).then(function(result){
                                        if (result.value) {
    
                                        window.location = "subjob";
    
                                        }
                                    })
    
                        </script>';
                }
            }else{

                echo'<script>
    
                swal({
                      type: "error",
                      title: "Subject Already Used!",
                      text: "Can not delete Subject | It used in eticket",
                      showConfirmButton: true,
                      confirmButtonText: "Close"
                      }).then(function(result){
                                if (result.value) {

                                window.location = "subjob";

                                }
                            })

                </script>';


            }
        
        }

        }
 }




?>
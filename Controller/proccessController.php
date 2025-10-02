<?php 

class proccessController{



    static public function ctrInsertProccess($value,$value1){

        $table = "et_proccess";

        $data = array("ticket_number"=>$value,"proccess_by"=>$value1);  

        $respone = proccessModel::mdlInsertProccess($table,$data);


    }


    // static public function ctrShowProccess($value,$item){

    //     $table ="et_proccess";
        
    //     $respone = proccessModel::mdlShowProccess($table,$item,$value);
        
    //     return $respone;

    // }

}

?>
<?php
// mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);


try{
    if(!isset($_GET["plan"])||!isset($_GET["amount"])){
        throw new Exception("SourceIssue");
    }
    require("RazorSrc/Razorpay.php");
    $plan=$_GET["plan"];
    $planAmt=$_GET["amount"];
    $api_key="";
    $api_secret="";
   
    use Razorpay\Api\Api;
    $api = new Api($api_key, $api_secret);
}
catch(throwable $e){
    http_response_code(500);
    // echo "Some error Happen";
    print_r($e->getMessage());
}


?>
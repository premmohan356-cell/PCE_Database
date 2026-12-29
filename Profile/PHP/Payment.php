<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
use Razorpay\Api\Api;
require("../../PHP/db.php");
$email=$_SESSION["username"];
$fullName="";
if($email){
    $stmt=$db->prepare("SELECT Full_Name AS name FROM userdetails WHERE Email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $userData=$stmt->get_result();
    if($userData->num_rows){
        $dataArr=$userData->fetch_assoc();
       $fullName= $dataArr["name"];
    }
}
try{
    if(!isset($_GET["plan"])||!isset($_GET["amount"])){
        throw new Exception("SourceIssue");
    }
    require("../RazorSrc/Razorpay.php");
    $plan=$_GET["plan"];
    $planAmt=$_GET["amount"];
    $api_key="rzp_test_UFLEtijAa9BPkC";
    // rzp_test_UFLEtijAa9BPkC
    $api_secret="n9Vjq7pFwTsJ0n5icucl2jtv";
    // n9Vjq7pFwTsJ0n5icucl2jtv
   
    $api = new Api($api_key, $api_secret);
   $order= $api->order->create(array('receipt' => 'receipt'.time(), 'amount' => $planAmt*100, 'currency' => 'INR', 'notes'=> array('plan'=> $plan,'amount'=> $planAmt))); // Amount is in currency subunits.
     $order_id=$order["id"];
     $Amount=$order["amount"];
     echo json_encode(array("order_id"=>$order_id,"Amount"=>$Amount,"Full_name"=>$fullName,"email"=>$email));

    }
catch(throwable $e){
    http_response_code(500);
    // echo "Some error Happen";
    print_r($e->getMessage());
}


?>
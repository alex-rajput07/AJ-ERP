<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include('../includes/config.php');

// extract($_REQUEST);
$status=$_POST["status"];
$firstname=$_POST["firstname"];
$amount=$_POST["amount"];
$txnid=$_POST["txnid"];
$posted_hash=$_POST["hash"];
$key=$_POST["key"];
$productinfo=$_POST["productinfo"];
$email=$_POST["email"];
$month=$_POST["udf1"];
$salt="";
// The salt is empty, which is a security risk for hash calculation if you were to verify it.
// You should get a valid salt from your payment gateway provider.

$user_id = isset($_SESSION['user_id'])?$_SESSION['user_id']:"";
$title = '';
$date = date('Y-m-d');

$item_id = 0;
if ($user_id && $status === 'success') {
    // Insert a record for the payment transaction
    $stmt = mysqli_prepare($db_conn, "INSERT INTO `posts` (`title`, `type`, `publish_date`, `status`, `author`) VALUES (?, 'payment', ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssi", $title, $date, $status, $user_id);
    if(mysqli_stmt_execute($stmt)){
        $item_id = mysqli_insert_id($db_conn);
    }
    
    // If payment post was created, add metadata
    if ($item_id > 0) {
        $payment_data = [
            'txn_id' => $txnid,
            'amount' => $amount,
            'firstname' => $firstname,
            'productinfo' => $productinfo,
            'status' => $status
        ];
    
        $stmt_meta = mysqli_prepare($db_conn, "INSERT INTO `metadata` (`item_id`, `meta_key`, `meta_value`) VALUES (?, ?, ?)");
        foreach($payment_data as $meta_key => $meta_value){
            mysqli_stmt_bind_param($stmt_meta, "iss", $item_id, $meta_key, $meta_value);
            mysqli_stmt_execute($stmt_meta);
        }
    }
    
    // Update the user's paid months
    $stmt_get = mysqli_prepare($db_conn, "SELECT `meta_value` FROM `usermeta` WHERE `user_id` = ? AND `meta_key` = 'paid_months'");
    mysqli_stmt_bind_param($stmt_get, "i", $user_id);
    mysqli_stmt_execute($stmt_get);
    $result = mysqli_stmt_get_result($stmt_get);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $months_array = unserialize($row['meta_value']);
        if (!in_array($month, $months_array)) {
            $months_array[] = $month;
        }
        $new_months = serialize($months_array);
        $stmt_update = mysqli_prepare($db_conn, "UPDATE `usermeta` SET `meta_value` = ? WHERE `user_id` = ? AND `meta_key` = 'paid_months'");
        mysqli_stmt_bind_param($stmt_update, "si", $new_months, $user_id);
        mysqli_stmt_execute($stmt_update);
    } else {
        $months_array = serialize([$month]);
        $stmt_insert = mysqli_prepare($db_conn, "INSERT INTO `usermeta` (`user_id`, `meta_key`, `meta_value`) VALUES (?, 'paid_months', ?)");
        mysqli_stmt_bind_param($stmt_insert, "is", $user_id, $months_array);
        mysqli_stmt_execute($stmt_insert);
    }
}

if (isset($_POST["additionalCharges"])) 
{
       $additionalCharges=$_POST["additionalCharges"];
        $retHashSeq = $additionalCharges.'|'.$salt.'|'.$status.'|||||||||||'.$email.'|'.$firstname.'|'.$productinfo.'|'.$amount.'|'.$txnid.'|'.$key;
  } else {
        $retHashSeq = $salt.'|'.$status.'|||||||||||'.$email.'|'.$firstname.'|'.$productinfo.'|'.$amount.'|'.$txnid.'|'.$key;
         }
		 $hash = hash("sha512", $retHashSeq);
       
	  
	  // echo $status." ".$txnid;
		if ($status == "success" && $txnid != "") 
		{
            $_SESSION['success_msg'] = "Transaction completed successfully. Your payment for the month of {$month} has been recorded.";
            header('Location: ../student/fees.php');
            exit();
		}
	     else 
		   {
           $_SESSION['error_msg'] = "Invalid Transaction. Please Try Again";
           header('Location: ../student/fees.php');
           exit();
		   }
?>	
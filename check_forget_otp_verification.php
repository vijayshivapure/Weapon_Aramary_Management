<?php
session_start();
if(isset($_POST['submit']))  {
    
    $digit1 = $_POST['digit_1'];
    $digit2 = $_POST['digit_2'];
    $digit3 = $_POST['digit_3'];
    $digit4 = $_POST['digit_4'];
    $mobile_no = $_SESSION['mobile_no'];
    
    $otp = $digit1 . $digit2 . $digit3 . $digit4;

}
?>
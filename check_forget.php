<?php
session_start();
if(isset($_POST['login_submit']))  {
    $mobile_no = $_POST['mobile_no'];

    $_SESSION['mobile_no'] = $mobile_no;







}
?>
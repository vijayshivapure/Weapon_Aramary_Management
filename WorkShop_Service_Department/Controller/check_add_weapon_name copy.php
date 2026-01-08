<?php
include '../config/config.php';

if(isset($_POST['add_weapon']))  {
    $weapon_name = $_POST['weapon_name'];
   // $weapon_type = $_POST['weapon_type'];
    $status = "Active";
    $name=$_SESSION['name'];
  $designation=$_SESSION['designation'];
  $employeeNo=$_SESSION['employeeNo'];
  $dateOfJoining=$_SESSION['dateOfJoining'];

    $data = array(
        
        "weaponName"=> $weapon_name,
        "status"=> $status,
        
    );

    $json_data = json_encode($data);

    $curl = curl_init();
    $url= BASE_URL . '/weapons/saveWeapon';
    curl_setopt_array($curl, array(
      CURLOPT_URL => $url,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS =>$json_data,
      CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json'
      ),
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);
   
    $json_response = json_decode($response);
    if (!empty($json_response)  && $json_response->Id >0) {
      $_SESSION['error_status'] = "weapon saved    unssuccessful";
      echo "<script>
     window.location.href = 'add_weapon_name.php';
     </script>";
        
      } else {
        
        $_SESSION['success_status'] = "weapon saved  successfully";
         echo "<script>
        window.location.href = 'add_weapon_name.php';
        </script>";
        
       
      }

}


if(isset($_POST['add_weapon_save']))  {
  $weapon_name = $_POST['weapon_name'];
 // $weapon_type = $_POST['weapon_type'];
  $status = "Active";
  $name=$_SESSION['name'];
$designation=$_SESSION['designation'];
$employeeNo=$_SESSION['employeeNo'];
$dateOfJoining=$_SESSION['dateOfJoining'];

  $data = array(
      
      "weaponName"=> $weapon_name,
      "status"=> $status,
      
  );

  $json_data = json_encode($data);

  $curl = curl_init();
  $url= BASE_URL . '/weapons/saveWeapon';
  curl_setopt_array($curl, array(
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS =>$json_data,
    CURLOPT_HTTPHEADER => array(
      'Content-Type: application/json'
    ),
  ));
  
  $response = curl_exec($curl);
  
  curl_close($curl);
 
  $json_response = json_decode($response);
  if (!empty($json_response)  && $json_response->Id >0) {
    $_SESSION['error_status'] = "weapon Name Already exist";
    echo "<script>
   window.location.href = 'add_weapon_index.php';
   </script>";
      
    } else {
      
      $_SESSION['success_status'] = "weapon saved  successfully";
       echo "<script>
      window.location.href = 'add_weapon_index.php';
      </script>";
      
     
    }

}
?>
<?php
 
if(isset($_POST['email'])) {
 
     
 
    // EDIT THE 2 LINES BELOW AS REQUIRED
 
    $email_to = "majid1618@gmail.com";
 
    $email_subject = "New Membership Form";
 
     
 
     
 
    function died($error) {
 
        // your error code can go here
 
        echo "We are very sorry, but there were error(s) found with the form you submitted. ";

 
        die();
 
    }
 
     
 
    // validation expected data exists
 
    if(!isset($_POST['nme']) ||
 
        !isset($_POST['nat']) ||
 
        !isset($_POST['dob']) ||
 
        !isset($_POST['pob']) ||
 
        !isset($_POST['pr'])) {
 
        died('We are sorry, but there appears to be a problem with the form you submitted.');      
 
    }
 
     
 
    $full_name = $_POST['nme']; // required
    $nationality = $_POST['nat']; // required
    $dateofbirth = $_POST['dob']; // required
    $placeofbirth = $_POST['pob']; // required
    $previous = $_POST['pr']; // required
    $record = $_POST['rec']; // required
    $lastpardate = $_POST['ond']; // required
    $nile = $_POST['par']; // required
    $intersted = $_POST['part']; // required
    $addrss = $_POST['adr']; // required
    $phon = $_POST['phn']; // required
    $email_from = $_POST['eml']; // required
    $hotelrate = $_POST['ht']; // required
    $preiornotice = $_POST['et']; // required
 
     


    $email_message = "Form details below.\n\n";
 
     
 
    function clean_string($string) {
 
      $bad = array("content-type","bcc:","to:","cc:","href");
 
      return str_replace($bad,"",$string);
 
    }
 
     
 
    $email_message .= "Full Name: ".clean_string($full_name)."\n";
    $email_message .= "Nationality: ".clean_string($nationality)."\n";
    $email_message .= "Date of birth: ".clean_string($dateofbirth)."\n";
    $email_message .= "Place of birth: ".clean_string($placeofbirth)."\n";
    $email_message .= "Previous Reces: ".clean_string($previous)."\n";
    $email_message .= "Time Record: ".clean_string($record)."\n";
    $email_message .= "Achieved On: ".clean_string($lastpardate)."\n";
    $email_message .= "Did I participate in the Nile International first Marathon, which was held in Khartoum, Sudan in 1996: ".clean_string($nile6)."\n";
    $email_message .= "Am I Interested in participation in the second Nile Maration: ".clean_string($intersted)."\n";
    $email_message .= "Full Address: ".clean_string($addrss)."\n";    
    $email_message .= "Phone Number: ".clean_string($phon)."\n";
    $email_message .= "Hotel Rate: ".clean_string($hotelrate)."\n";
    $email_message .= "Preior Notice Period: ".clean_string($preiornotice)."\n";
 

 
// create email headers
 
$headers = 'From: '.$email_from."\r\n".
 
'Reply-To: '.$email_from."\r\n" .
 
'X-Mailer: PHP/' . phpversion();
 
@mail($email_to, $email_subject, $email_message, $headers); 
 
?>
 
 
 
<!-- include your own success html here -->
 
 
 
Thank you for contacting us. We will be in touch with you very soon.
 
 
 
<?php
 
}
 
?>
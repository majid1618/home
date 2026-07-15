<?php
 
if(isset($_POST['eml'])) {
 
     
 
    // EDIT THE 2 LINES BELOW AS REQUIRED
 
    $email_to = "majid1618@gmail.com";
 
    $email_subject = "Mail Form: Majid.NGE.SD";
 
     
 
     
 
    function died($error) {
 
        // your error code can go here
 
        echo "I am very sorry, but there were error(s) found with the form you submitted. ";

 
        die();
 
    }
 
                   
    // validation expected data exists
 
    if(!isset($_POST['subject']) ||
 
        !isset($_POST['firstname']) ||
 
        !isset($_POST['lastname']) ||
 
        !isset($_POST['eml']) ||
 
        !isset($_POST['message'])) {
 
        died('We are sorry, but there appears to be a problem with the form you submitted.');      
 
    }
 
     
 
    $first_name = $_POST['firstname']; // required
    $last_name = $_POST['lastname']; // required
    $subject = $_POST['subject']; // required
    $email_from = $_POST['eml']; // required
    $message = $_POST['message']; // required
       


    $email_message = "Form details below.\n\n";
 
     
 
    function clean_string($string) {
 
      $bad = array("content-type","bcc:","to:","cc:","href");
 
      return str_replace($bad,"",$string);
 
    }
 
     
 
    $email_message .= "First Name: ".clean_string($first_name)."\n";
    $email_message .= "Last Name: ".clean_string($last_name)."\n";
    $email_message .= "Email: ".clean_string($email_from)."\n";
    $email_message .= "Subject: ".clean_string($subject)."\n";
    $email_message .= "Message: ".clean_string($message)."\n";
 
// create email headers
 
$headers = 'From: '.$email_from."\r\n".
 
'Reply-To: '.$email_from."\r\n" .
 
'X-Mailer: PHP/' . phpversion();
 
@mail($email_to, $email_subject, $email_message, $headers); 
 
?>
 
 
 
<!-- Success html here message -->
 
 
 
Thank you, your message has been successfully sent.
 
 
<?php
 
}
 
?>

<html>
<meta http-equiv="refresh" content="5;url=http://majid.nge.sd">
</html>
<?php
if (isset($_POST['submit'])) {
    //send email
   	$name = $_POST['name'];
	$eml = $_POST['eml'];
	$phone = $_POST['phone'];
	$sub=$_POST['sub'];
	$msg=$_POST['msg'];
	
	/* echo $name;
	echo $email;
	echo $cname;
	echo $phone;
	echo $message;
	exit; */

    $subject1 = "Enquiry - NRJ DIGITAL SOLUTIONS";
	
	$mail_message ='<html><head><link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css"><style>body {font-family: Helvetica,Arial,sans-serif; }.row{ background:#fff;padding-left:20px;}.row #col1 {padding:5px;} table tr td{background:#f0f0f0;max-width:550px;min-hieght:20px;;overflow:auto;font-size:12px;font-family: Helvetica,Arial,sans-serif; font-size: 14px; color: rgb(63, 67, 69); line-height: 24px;padding-right:10px;}</style></head><body style="background:#fff"><div style="background: #00CCCC;width:600px;hieght:140px;border: 2px solid #00CCCC;	border-top-left-radius: 5px;border-top-right-radius: 5px;padding:10px;"><div align="center"><span style="color:#fff;text-align: left; font-family: Helvetica,Arial,sans-serif;font-size:40px;">ENQUIRY</span></div></div><div style="background:#fff;width:600px;hieght:140px;padding:10px;border: 2px solid #00CCCC;"><P style="text-align: left; font-family: Helvetica,Arial,sans-serif; font-size: 14px; color: rgb(63, 67, 69); line-height: 24px;">Hi,<br>You Have Received An Enquiry.</P><div class="row"><div id="col1"><table><tr><td style="background:#33CCFF;">Name</td><td>';
	$mail_message .=  $name;
	$mail_message .= '</td></tr><tr><td style="background:#33CCFF;">Email</td><td>';
	$mail_message .= $eml;
	$mail_message .= '</td></tr><tr><td style="background:#33CCFF;">Phone</td><td>';
	$mail_message .= $phone;
	$mail_message .= '</td></tr><tr><td style="background:#33CCFF;">Subject</td><td>';
	$mail_message .= $sub;
	$mail_message .= '</td></tr><tr><td style="background:#33CCFF;">Message</td><td>';
	$mail_message .=  $msg;
	
	$mail_message .= '</td></tr></table></div></div><P style="text-align: left; font-size: 14px; color: rgb(63, 67, 69); line-height: 24px;">Thank you! <br>NRJ DIGITAL SOLUTIONS</p></div>
	
	<P style="text-align: left; font-size: 12px; color: #333; text-align: justify; line-height: 18px;">Disclaimer: This email and any files transmitted with it are confidential and intended solely for the use of the individual or entity to whom they are addressed. If you have received this email in error please notify the system manager. This message contains confidential information and is intended only for the individual named. If you are not the named addressee you should not disseminate, distribute or copy this e-mail. Please notify the sender immediately by e-mail if you have received this e-mail by mistake and delete this e-mail from your system. If you are not the intended recipient you are notified that disclosing, copying, distributing or taking any action in reliance on the contents of this information is strictly prohibited.</p>	

	<P style="text-align: left; font-size: 12px; font-weight: bold; color: #333; line-height: 24px;">&copy; 2018. Email By <a target="_blank" href="http://www.nrjdigitalsolutions.com/">NRJ DIGITAL SOLUTIONS</a></p>
	
	
	</body></html>';
	
/* 	echo $name;
	echo $email;
	echo $cname;
	echo $phone;
	echo $message;
	exit; */
			
	$message_email = " Thank you for contacting NRJ DIGITAL SOLUTIONSS. We will get back you soon.";
 
     $headers = "From: JALARAM SUPPLIERS " . "\r\n";
    //$headers .= "Reply-To: ". strip_tags($_POST['req-email']) . "\r\n";
    //$headers .= "CC: susan@example.com\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
//reciever 
    mail("pravin@nrjdigitalsolutions.com", $subject1, $mail_message, $headers);
  //  mail("npalsetkar@gmail.com", $subject1, $mail_message, $headers);
// to sender
    mail($email, $subject1, $message_email, $headers);
// to Universal
//	mail("info@nrjdigitalsolutions.com", $subject1, $mail_message, $headers);
	
	//echo $message ;
	
			echo '<script type="text/javascript">
				alert("Message has been Delivered");
				window.location="index.php";
				</script>';			
}
?>

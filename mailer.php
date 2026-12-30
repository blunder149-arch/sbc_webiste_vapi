<?php
if(isset($_POST['submit']))
	{
		/*
		$g_resp=$_POST['g-recaptcha-response'];
		$secret="6LddLgMoAAAAAK86dL27HeM6wZecyH-C5-xkUBK7"; // Secret key provided by google
		$postdata="secret=".$secret."&response=".$g_resp; // we will post the data to the google 
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,"https://www.google.com/recaptcha/api/siteverify");
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $postdata);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$server_output = curl_exec($ch); // response from the google 
		$out=json_decode($server_output);
		curl_close ($ch);
		
		if($out->success ==1)
		*/
		if(true)
		{
			$name = $_POST['name'];
			$email = $_POST['email'];
			$phone = $_POST['phone'];
			$add = $_POST['add'];
			$apro = $_POST['apro'];
			$cby = $_POST['cby'];
			$msg=$_POST['msg'];

			// Save enquiry to sbc_db so it appears in Admin Panel -> Enquiries
			require_once __DIR__ . '/admin/includes/db.php';
			try {
				$db_conn = get_db_connection();
				$full_msg = trim($msg . (!empty($add) ? "\nAddress: " . $add : "") . (!empty($cby) && $cby !== 'None' ? "\nPreferred Contact: " . $cby : ""));
				$empty_company = '';
				$enq_stmt = $db_conn->prepare("INSERT INTO enquiries (name, company, email, phone, product, message, status) VALUES (?, ?, ?, ?, ?, ?, 'New')");
				if ($enq_stmt) {
					$enq_stmt->bind_param("ssssss", $name, $empty_company, $email, $phone, $apro, $full_msg);
					$enq_stmt->execute();
				}
			} catch (Exception $e) {
				// Ignore DB log errors so mail flow is unaffected
			}
	
			$subject = "Enquiry - Shree Balaji Corporation";
			$mail_message ='<html><head><link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css"><style>body {font-family: Helvetica,Arial,sans-serif; }.row{ background:#fff;padding-left:20px;}.row #col1 {padding:5px;} table tr td{background:#f0f0f0;max-width:550px;min-hieght:20px;;overflow:auto;font-size:12px;font-family: Helvetica,Arial,sans-serif; font-size: 14px; color: rgb(63, 67, 69); line-height: 24px;padding-right:10px;}</style></head><body style="background:#fff"><div style="background: #00CCCC;width:600px;hieght:140px;border: 2px solid #00CCCC;	border-top-left-radius: 5px;border-top-right-radius: 5px;padding:10px;"><div align="center"><span style="color:#fff;text-align: left; font-family: Helvetica,Arial,sans-serif;font-size:40px;">ENQUIRY</span></div></div><div style="background:#fff;width:600px;hieght:140px;padding:10px;border: 2px solid #00CCCC;"><P style="text-align: left; font-family: Helvetica,Arial,sans-serif; font-size: 14px; color: rgb(63, 67, 69); line-height: 24px;">Hi,<br>You Have Received An Enquiry.</P><div class="row"><div id="col1"><table><tr><td style="background:#33CCFF;">Name</td><td>';
			$mail_message .=  $name;
			$mail_message .= '</td></tr><tr><td style="background:#33CCFF;">Email</td><td>';
			$mail_message .= $email;
			$mail_message .= '</td></tr><tr><td style="background:#33CCFF;">Phone</td><td>';
			$mail_message .= $phone; 
			$mail_message .= '</td></tr><tr><td style="background:#33CCFF;">Address</td><td>';
			$mail_message .=  $add;
			$mail_message .= '</td></tr><tr><td style="background:#33CCFF;">Product</td><td>';
			$mail_message .=  $apro;
			$mail_message .= '</td></tr><tr><td style="background:#33CCFF;">Contact By</td><td>';
			$mail_message .=  $cby;
			$mail_message .= '</td></tr><tr><td style="background:#33CCFF;">Message</td><td>';
			$mail_message .=  $msg;
			$mail_message .= '</td></tr></table></div></div><P style="text-align: left; font-size: 14px; color: rgb(63, 67, 69); line-height: 24px;">Thank you! <br>Shree Balaji Corporation</p></div>
			<P style="text-align: left; font-size: 12px; color: #333; text-align: justify; line-height: 18px;">Disclaimer: This email and any files transmitted with it are confidential and intended solely for the use of the individual or entity to whom they are addressed. If you have received this email in error please notify the system manager. This message contains confidential information and is intended only for the individual named. If you are not the named addressee you should not disseminate, distribute or copy this e-mail. Please notify the sender immediately by e-mail if you have received this e-mail by mistake and delete this e-mail from your system. If you are not the intended recipient you are notified that disclosing, copying, distributing or taking any action in reliance on the contents of this information is strictly prohibited.</p>	
			<P style="text-align: left; font-size: 12px; font-weight: bold; color: #333; line-height: 24px;">&copy; 2023. Email By <a target="_blank" href="https://shreebalajicorps.com/">Shree Balaji Corporation</a></p>
			</body></html>';
			$message_email = "Hey!<br><br>Thank you for contacting Shree Balaji Corporation. Our Sales Person will get back to you soon.";  
			$headers = "From: Shree Balaji Corporation <mail@shreebalajicorps.com>" . "\r\n";
			//$headers .= "Reply-To: ". strip_tags($_POST['req-email']) . "\r\n";
			//$headers .= "CC: susan@example.com\r\n";
			$headers .= "MIME-Version: 1.0\r\n";
			$headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
		//reciever 
			 if(mail("<pravinnayaka97@gmail.com>", $subject, $mail_message, $headers,"-fmail@shreebalajicorps.com"))  
			 {
			//echo "Receiver Send";
			}
			//reciever NRJ Digital Solutions 
			// to sender
			if(mail("<$email>", $subject, $message_email, $headers,"-fmail@shreebalajicorps.com"))
			{
			//echo "SENDER Send";
			}
			echo '<script type="text/javascript">
				alert("Thank you for contacting Shree Balaji Corporation. Our Sales Person will get back to you soon");
				window.location="index";
				</script>';
				
			}else
			{
				// failure
				// place the fail code. 
				//echo "captcha failure try again";
				echo '<script type="text/javascript">
							alert("Please Select reCAPTCHA");
							window.location="contact-us";
							</script>';
			}
}
?>
<?php
$load_addons = 'contact_us';
require(__DIR__ . '/../../../system/config_addons.php');

function sendContactUs($smail, $subject, $content){
	global $data;
	require BOOM_PATH . '/system/mailer/autoload.php';

	$mail = new PHPMailer\PHPMailer\PHPMailer;
	$email['subject'] = $subject;
	$email['content'] = nl2br($content);
	$email['email'] = $smail;
	$template = boomTemplate('../addons/contact_us/system/contact_template', $email);
	if($data['mail_type'] == 'smtp'){
		$mail->isSMTP();
		$mail->Host = $data['smtp_host'];
		$mail->SMTPAuth = true;
		$mail->Username = $data['smtp_username'];
		$mail->Password = $data['smtp_password'];
		$mail->SMTPSecure = $data['smtp_type'];
		$mail->Port = $data['smtp_port'];
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
	}
	else {
		$mail->IsMail();
	}
	$mail->setFrom($data['site_email'], $data['email_from']);
	$mail->AddReplyTo($smail, $data['user_name']);
	if(!filter_var($data['custom1'], FILTER_VALIDATE_EMAIL)){
		return 0;
	}
	$mail->addAddress($data['custom1']);
	$mail->isHTML(true);
	$mail->CharSet = 'utf-8';
	$mail->Subject = $lang['contact_title'];
	$mail->MsgHTML($template);
	if(!$mail->send()) {
	   return 0;
	} 
	else {
		return 1;
	}
}
if(isset($_POST['email'], $_POST['subject'], $_POST['message'])){
	$subject = $_POST['subject'];
	$message = $_POST['message'];
	$email = $_POST['email'];
	if($subject == ''){
		$subject = $lang['no_subject'];
	}
	if(isTooLong($message, 4000)){
		echo 0;
		die();
	}
	if(!canContactUs()){
		echo 0;
		die();
	}
	if(!canSendContactUs()){
		echo 0;
		die();
	}
	if(!isEmail($email)){
		echo 2;
		die();
	}
	$contact = sendContactUs($email, $subject, $message);
	if($contact == 1){
		insertMail($data, 'contact_us');
	}
	echo $contact;
	die();
}
if(isset($_POST['set_contact_email'], $_POST['set_contact_access'], $_POST['set_contact_max'])){
	$contact_email = escape($_POST['set_contact_email']);
	$contact_rank = escape($_POST['set_contact_access']);
	$contact_max = escape($_POST['set_contact_max']);
	$mysqli->query("UPDATE boom_addons SET addons_access = '$contact_rank', custom1 = '$contact_email', custom2 = '$contact_max' WHERE addons = 'contact_us'");
	echo 5;
	die();
}
?>
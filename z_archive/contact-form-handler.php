<?php
$errors = '';
$myemail = 'horseradish1@gmail.com';//<-----Put Your email address here.
if(empty($_POST['name'])  ||
   empty($_POST['email']) ||
   empty($_POST['message']))
{
    $errors .= "\n Error: all fields are required";
}

$name = $_POST['name'];
$email_address = $_POST['email'];
$message = $_POST['message'];

if (!preg_match(
"/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/i",
$email_address))
{
    $errors .= "\n Error: Sorry, that doesn't look like a real email address";
}

if( empty($errors))
{
	$to = $myemail;
	$email_subject = "!! Sent from jrhren.com site: $name";
	$email_body = "From jrhren.com: ".
	" ID:\n Their Name: $name \n Their Email: $email_address \n MSG: \n $message";

	$headers = "From: $myemail\n";
	$headers .= "Reply-To: $email_address";

	mail($to,$email_subject,$email_body,$headers);
	//redirect to the 'thank you' page
	header('Location: http://staging.jrhren.com');
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<title>Oops!</title>
</head>

<body>
<!-- This page is displayed only if there is some error -->
<?php
echo nl2br($errors);
?>
<br /><br />
Sorry, it looks like a mistake was made. Let's try this again.<br /><br />

<a href="http://www.jrhren.com">Joseph R. Hren :: Design Portfolio</a>

</body>
</html>

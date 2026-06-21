<?php
$errors = '';
$myemail = 'joseph.r.hren@gmail.com';//<-----Put Your email address here.
if(empty($_POST['name'])  ||
   empty($_POST['email']) ||
   empty($_POST['message']))
{
    $errors .= "\n Error: all fields are required";
}

$name = $_POST['name'];
$email = $_POST['email'];
$dropdown = $_POST['dropdown'];
$message = $_POST['message'];

if (!preg_match(
"/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/i",
$email))
{
    $errors .= "\n Error: Sorry, that doesn't look like a real email address";
}

if( empty($errors))
{
	$to = $myemail;
	$email_subject = "!! Sent from jrhren.com site: $name";
	$email_body = "From Portfolio site: ".
	" CONTENT:\n Their Name: $name \n Their Email: $email \n Selection: $dropdown \n MSG: \n $message";

	$headers = "From: $email\n";
	$headers .= "Reply-To: $email";

	mail($to,$email_subject,$email_body,$headers);
	//redirect to the 'thank you' page
  	//redirect to the 'thank you' page
	header('Location: http://staging.jrhren.com');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/jrhren.css">
  <title>Joseph R. Hren :: Error</title>
</head>


<body>
  <div class="body4">
    <div class="container">

<!-- This page is displayed only if there is some error -->
<?php
echo nl2br($errors);
?>
<br /><br />
<h1>Looks like a mistake was made. It might have been us. Let's try this again.</h1><br /><br />

<a href="http://staging.jrhren.com">Joseph R. Hren :: Design Portfolio</a>
  </div> </div>
</body>
</html>

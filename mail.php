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
	header('Location: http://www.jrhren.com/thanks.html');
}


// ERROR PAGE = ALL THE HTML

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

  <section> <!-- MENU -->
    <nav class="navbar navbar-expand-md fixed-top menu" >
      <div class="container">


        <a class="navbar-brand nav-item nav-link scroll home_logo" href="#home_top">
          <div style="width:42px; position: relative;float:left;">
  <img src="images/assets/menu_logo.png" style="margin-bottom:-16px;margin-top:-13px;margin-left:-6px;width:132%" />
  </div>
      <div class="small slate_light" style="letter-spacing:.07em;position: relative;float:left;padding-top:4px;padding-left:14px;">JOSEPH R. HREN</div></a>

         <button class="navbar-toggler navbar-dark btn btn-outline-secondary slate" type="button" data-toggle="collapse" data-target="#hamburger" >

          <span class="navbar-toggler-icon"></span></button>
          <div class="collapse navbar-collapse navbar-dark" id="hamburger">

            <div class="navbar-nav ml-auto">
              <a href="#home_cases" class="nav-item nav-link scroll">UX CASE STUDIES</a>
              <a href="#home_portfolio" class="nav-item nav-link scroll">VISUAL DESIGN</a>
              <a href="#home_about" class="nav-item nav-link scroll">ABOUT</a>
              <a href="#home_footer" class="nav-item nav-link scroll">CONTACT</a>

            </div>
          </div>
        </div>
    </nav>
  </section> <!-- END MENU -->

<!-- ERROR SECTION -->

  <div class="body4">
    <div class="container mt-5 pt-5">

<!-- This page is displayed only if there is some error -->
<?php
echo nl2br($errors);
?>
<br /><br />
<h1>Looks like a mistake was made. It might have been us. <br / />
  Sorry — let's try this again.</h1><br /><br />

<a href="http://www.jrhren.com">Or, click here to link back to the home page:
</br/>Joseph R. Hren :: Design Portfolio</a>
  </div> </div>
<!-- END ERROR SECTION -->
<!-- END ERROR SECTION -->

  <!-- Contact -->
  <div id="home_footer"><a name="home_footer"></a></div>

  <section class="body4 py-5">
      <div class="container">


        <div class="section_rule_cont"></div>
          <div class="row justify-content-center py-4">
            <div class="col text-center">
            <div class="pb-4 type_main_title" >DROP ME A LINE.</div>
          </div></div>

  <div class="row">
    <div class="col-12 col-md-9 col-lg-5">
      <h1 class="type_foot_title">LET'S BE IN TOUCH:</h1><br />

      <form action="mail.php" method="POST">
      <input type="text" name="name" class="field" placeholder="&nbsp;&nbsp;YOUR NAME" required /><br />
      <input type="text" name="email" class="field" placeholder="&nbsp;&nbsp;EMAIL ADDRESS" required /><br />
      <select name="dropdown" size="1" class="dropdown">
      <option value="No Dropdown Selection"><span class="smlr">REASON FOR CONTACT</span></option>
      <option value="I'm a fan of your work">I'm a fan of your work</option>
      <option value="Resume Request">Resume request</option>
      <option value="Let's talk about a job">Let's talk about a job</option>
      <option value="I'd like to collaborate with you">I'd like to collaborate with you</option>
      <option value="Something else">Something else</option>
      PICK ONE 2</select><br />
      <textarea name="message" class="field" placeholder="&nbsp;&nbsp;YOUR MESSAGE" required></textarea><br />
      <input type="submit" value="SEND" class="btn_foot">
      </form>

    </div>

    <div class="col-12 col-md-3 col-lg-2">
      <h1 class="type_foot_title">LET'S BE SOCIAL:</h1><br />
  <p class="social_links">
    <div class="row" style="margin-top: -3em;">

    <div class="col-3 col-md-12 mb-1 s_link">
    <a href="https://www.linkedin.com/in/joseph-hren/" target="_blank">
  <img src="images/assets/icons/linkedin.png" />
      &nbsp;&nbsp;LinkedIn</a></div>

    <div class="col-3 col-md-12 my-1 s_link">
  <a href="https://angel.co/joseph-r-hren" target="_blank">
  <img src="images/assets/icons/angellist.png" />
    &nbsp;&nbsp;AngelList</a></div>

    <div class="col-3 col-md-12 my-1 s_link">
  <a href="https://dribbble.com/horseradish" target="_blank">
  <img src="images/assets/icons/dribbble.png" />
    &nbsp;&nbsp;Dribbble</a></div>

    <div class="col-3 col-md-12 my-1 s_link">
  <a href="https://twitter.com/horseradish13" target="_blank">
  <img src="images/assets/icons/twitter.png" />
    &nbsp;&nbsp;Twitter</a></div>

      <div class="col-3 col-md-12 my-1 s_link">
  <a href="https://www.pinterest.com/horseradish13/boards/" target="_blank">
  <img src="images/assets/icons/pinterest.png" />
    &nbsp;&nbsp;Pinterest</a></div>

    <div class="col-3 col-md-12 my-1 s_link">
  <a href="https://medium.com/@josephhorseradishhren" target="_blank">
  <img src="images/assets/icons/medium.png" />
    &nbsp;&nbsp;Medium</a></div>

      <div class="col-3 col-md-12 my-1 s_link">
  <a href="https://www.behance.net/horseradish" target="_blank">
  <img src="images/assets/icons/behance.png" />
    &nbsp;&nbsp;Behance</a></div>

  </div>
  </p>

    </div>

    <div class="col-12 col-md-12 col-lg-5 text-center" >
  <h1 class="type_foot_title">JOSEPH IS BASED IN OAKLAND, CALIFORNIA:</h1>
  <a target="_blank" href="https://brokeassstuart.com/blog/2015/09/01/10-reasons-why-oakland-beats-san-francisco/"><img src="images/assets/map_oakland.jpg" class="map" /></a>
    </div>

  <div class="col-12">
    <footer>
      <p class="small align-self-end footer">
      &copy; Copyright 2018 by Joseph R. Hren.   Designed & Built in Atom using Bootstrap 4, JavaScript, and PHP.
      </p>
    </footer>
  </div>


  </div><!-- end row-->

      </div>

  </section> <!-- END Contact -->

</body>
</html>

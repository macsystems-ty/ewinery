<?php session_start(); ?>
<?php 
	//Initialising local and global variables
	$_SESSION['company_name'] = "South Trust";
	$company_name = $_SESSION['company_name'];
	
	$_SESSION['company_email'] = "contact@strustbn.com";
	$company_email = $_SESSION['company_email'];
	
	$_SESSION['company_email_2'] = "support@strustbn.com";
	$company_email_2 = $_SESSION['company_email_2'];
	
	$_SESSION['company_url'] = "https://strustbn.com/ny";
	$company_url = $_SESSION['company_url'];
	
	$_SESSION['whatsapp_phone'] = "";
	$whatsapp_phone = $_SESSION['whatsapp_phone'];
	
	$_SESSION['company_description'] = "South Trust Online Banking | Savings, Loan, Mortgage";
	$company_description = $_SESSION['company_description'];
	
	$_SESSION['company_content'] = "Savings, Loan, Mortgage | Online Banking";
	$company_content = $_SESSION['company_content'];
	
	$_SESSION['company_livechat'] = "<!-- Smartsupp Live Chat script -->
                                        <script type='text/javascript'>
                                        var _smartsupp = _smartsupp || {};
                                        _smartsupp.key = 'd63ef4001996401390682dd201b5af8ad075fcce';
                                        window.smartsupp||(function(d) {
                                          var s,c,o=smartsupp=function(){ o._.push(arguments)};o._=[];
                                          s=d.getElementsByTagName('script')[0];c=d.createElement('script');
                                          c.type='text/javascript';c.charset='utf-8';c.async=true;
                                          c.src='https://www.smartsuppchat.com/loader.js?';s.parentNode.insertBefore(c,s);
                                        })(document);
                                        </script>";
	$company_livechat = $_SESSION['company_livechat'];
?>
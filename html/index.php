<?php
	require("../includes/config.php");
	$config = json_decode(file_get_contents("../includes/page-config.json"));
	require('../includes/setup.php');
	$template_file = $config->default_template;

	$page = "";

	if ((isset($_POST['speaker_submit'])) && ($_POST['speaker_submit'] == 1)) { 
		handleSpeakerForm($_POST);
		echo 1; exit;
	}
	if ((isset($_POST['newsletter_submit'])) && ($_POST['newsletter_submit'] == 1)) { 
		handleNewsletterForm($_POST);
		echo 1; exit;
	}

	if ($_SERVER['REQUEST_URI']  === '/')  { 
		$page = "home";
	}
	else {
		$parts = explode("/", $_SERVER['REQUEST_URI']);
		# figure out page from URL
		if ((count($parts) > 2) && (!isset($_GET['code']))) {
			header('Content-Type: text/html; charset=utf-8');
			header("HTTP/1.0 404 Not Found");
			$page = "404";
		}
		else if (preg_match('/^\/agenda/', $_SERVER['REQUEST_URI'])) { $page = 'agenda'; }
		else if (preg_match('/^\/speakers/', $_SERVER['REQUEST_URI'])) { $page = 'speakers'; }
		else if (preg_match('/^\/speak/', $_SERVER['REQUEST_URI'])) { $page = 'speak'; }
		else if (preg_match('/^\/sponsors/', $_SERVER['REQUEST_URI'])) { $page = 'sponsors'; }
		else if (preg_match('/^\/about/', $_SERVER['REQUEST_URI'])) { $page = 'about'; }
		else if (preg_match('/^\/venue/', $_SERVER['REQUEST_URI'])) { $page = 'venue'; }
		else if (preg_match('/^\/gallery/', $_SERVER['REQUEST_URI'])) { $page = 'gallery'; }
		else if (preg_match('/^\/about/', $_SERVER['REQUEST_URI'])) { $page = 'about'; }
		else if (preg_match('/^\/sponsor-now/', $_SERVER['REQUEST_URI'])) { $page = 'sponsor-now'; }
		else if (preg_match('/^\/sponsor-submit/', $_SERVER['REQUEST_URI'])) { $page = 'sponsor-submit'; }
		else if (preg_match('/^\/privacy-policy/', $_SERVER['REQUEST_URI'])) { $page = 'privacy-policy'; }
		else if (preg_match('/^\/code-of-conduct/', $_SERVER['REQUEST_URI'])) { $page = 'code-of-conduct'; }
		else if (preg_match('/^\/contact-submit/', $_SERVER['REQUEST_URI'])) { $page = 'contact-submit'; }
		else if (preg_match('/^\/contact/', $_SERVER['REQUEST_URI'])) { $page = 'contact'; }
		else if (preg_match('/^\/faq/', $_SERVER['REQUEST_URI'])) { $page = 'faq'; }
		else if (preg_match('/^\/terms/', $_SERVER['REQUEST_URI'])) { $page = 'terms'; }
		else if (preg_match('/^\/tickets/', $_SERVER['REQUEST_URI'])) { $page = 'tickets'; }
		else { 	
				error_log(" --- page: " . $page);
				header('Content-Type: text/html; charset=utf-8');
				header("HTTP/1.0 404 Not Found");
				$page = "404";
			}
	}


	$page_config = "";
	$page_content = "<em>Coming soon</em>";

	if ($page == 404) { 
		ob_start();
		require("../includes/404-content.php");
		$page_content = ob_get_clean();
	}
	else { 

		foreach ($config->pages as $p) { 
			if ($p->internal_name == $page) { $page_config = $p; }	
		}


		if (!empty($page_config)) { 
			if (file_exists("../includes/" . $page_config->content)) { 
				$page_content = "";
				ob_start();
				require("../includes/" . $page_config->content);
				$page_content = ob_get_clean();
			}
		}
	}


	require("../includes/" . $template_file);
?>

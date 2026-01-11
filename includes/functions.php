<?php

	// SET UP VARIOUS GLOBALS
	define('SPEAKER_SUBMISSION_DEADLINE', 'August 31, 2025 11:59:59 AM');
	define('SPEAKER_DEADLINE_BYPASS', '8bd45dc3247d07d1a293ed69ff825187');


	function setupDB() {
		// set up db connection
		$dbh = mysqli_init();
		mysqli_real_connect($dbh, DB_MAIN_HOST, DB_MAIN_USER, DB_MAIN_PASS, DB_MAIN_NAME, DB_MAIN_PORT) or die("Couldn't connect to main database.\n");
		return $dbh;
	}


	function findVid($url) { // extract video ID from YT url
		$parts = explode('watch?v=', $url);
		return $parts[1];
	}

	function handleSpeakerForm($data) { 
		$data['submission_date'] = date('Y-m-d H:i:s');

		// backup data
		$filename = FORM_SAVE_LOCATION . '/' . "speaker-" . time() . ".json";
		file_put_contents($filename, json_encode($data));

		// send an email
		$mail = new PHPMailer\PHPMailer\PHPMailer();
		try {
			//Server settings
			$mail->SMTPDebug = false;
			$mail->isSMTP();
			$mail->AuthType   = 'LOGIN';
			$mail->Host       = SMTP_HOST;
			$mail->SMTPAuth   = true;
			$mail->Username   = SMTP_USERNAME;
			$mail->Password   = SMTP_PASSWORD;
			$mail->SMTPSecure = 'tls';
			$mail->Port       = SMTP_PORT;

			//Recipients
			$mail->setFrom('info@meetmagentonyc.com', 'MMNY Info');
			$mail->addAddress('meetmagentonewyork@gmail.com', 'MMNYC');
			$mail->addReplyTo($data['email'], $data['firstname'] . ' ' . $data['lastname']);
			$mail->addBCC('aric.watson@gmail.com');

			//Content
			$mail->isHTML(true); 
			$mail->Subject = 'New Speaker submission: ' . $data['email'];
			$mail->Body    = " <p>A new speaker submission was submitted on the site.</p>";
			foreach ($data as $k => $v) { $mail->Body .= $k . ': ' . $v . "<br />"; }

			$mail->AltBody = strip_tags($mail->Body);

			$mail->send();
			error_log("Speaker submission email sent: " . $data['email']);

		} catch (Exception $e) {
			error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
		}

		//$g_url = 'https://script.google.com/macros/s/AKfycby0ShIvpBWMU6QKclDn6MwHckw8ZC9J2Of0rUGkQniOctJrXzbvUHD9ZON3qPA2FOrmlw/exec';
		$g_url = 'https://script.google.com/macros/s/AKfycbxQu2K9TId649XleCFRRFHUzlhP2uMtMhWlC4VPm1hIImBSA-CyQpMw9x9Ej_b-gqgN/exec';

		// Get cURL resource
		$curl = curl_init();
		// Set some options
		curl_setopt_array($curl, array(
		CURLOPT_URL => $g_url,
		CURLOPT_POST => 1,
		CURLOPT_POSTFIELDS => $data
		));

		// Send the request, save response to $resp
		$resp = curl_exec($curl);

		// Show response/error
		error_log(" --- curl to google response --- ");
		error_log(curl_error($curl));
		error_log($resp);
		error_log(" --- end curl response --- ");

		// Close request to clear up some resources
		curl_close($curl);
	} // handleSpeakerForm


	function handleNewsletterForm($data) { 
		$data['submission_date'] = date('Y-m-d H:i:s');
		$numbers = explode(',', $data['numbers']);
		var_dump($numbers);

		if ($numbers[0] + $numbers[1] != $data['math_check']) {
			error_log(' --- invalid math check, ignoring newsletter submission');
			exit;
		}

		// backup data
		$filename = FORM_SAVE_LOCATION . '/' . "newsletter-" . time() . ".json";
		file_put_contents($filename, json_encode($data));

		// save to data file
		$filename = FORM_SAVE_LOCATION . '/' . "newsletter-signups.txt";
		$fp = fopen($filename, 'a');
		$line = [
			$data['email'],
			$data['first_name'],
			$data['last_name'],
			$data['submission_date']
		];
		fputcsv($fp, $line);
		fclose($fp);

		// send an email
		$mail = new PHPMailer\PHPMailer\PHPMailer();
		try {
			//Server settings
			$mail->SMTPDebug = false;
			$mail->isSMTP();
			$mail->AuthType   = 'LOGIN';
			$mail->Host       = SMTP_HOST;
			$mail->SMTPAuth   = true;
			$mail->Username   = SMTP_USERNAME;
			$mail->Password   = SMTP_PASSWORD;
			$mail->SMTPSecure = 'tls';
			$mail->Port       = SMTP_PORT;

			//Recipients
			$mail->setFrom('info@meetmagentonyc.com', 'MMNY Info');
			$mail->addAddress('info@meetmagentonyc.com', 'MMNYC');
			$mail->addReplyTo($data['email'], $data['firstname'] . ' ' . $data['lastname']);
			$mail->addBCC('aric.watson@gmail.com');

			//Content
			$mail->isHTML(true); 
			$mail->Subject = 'New Newsletter submission: ' . $data['email'];
			$mail->Body    = " <p>A new newsletter submission was submitted on the site.</p>";
			foreach ($data as $k => $v) { $mail->Body .= $k . ': ' . $v . "<br />"; }

			$mail->AltBody = strip_tags($mail->Body);

			$mail->send();
			error_log("Newsletter submission email sent: " . $data['email']);

		} catch (Exception $e) {
			error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
		}

	} // handleNewsletterForm


	function handleSponsorForm($data) { 
		// backup data
		$data = new stdClass();
		$data->first_name = $_POST['firstname'];
		$data->last_name = $_POST['lastname'];
		$data->email = $_POST['email'];
		$data->company = $_POST['company'];
		$data->message = $_POST['message'];
		$filename = FORM_SAVE_LOCATION . '/' . "sponsor-" . time() . ".json";
		file_put_contents($filename, json_encode($data));

		$mail = new PHPMailer\PHPMailer\PHPMailer();
		try {
			//Server settings
			$mail->SMTPDebug = false;
			$mail->isSMTP();
			$mail->AuthType   = 'LOGIN';
			$mail->Host       = SMTP_HOST;
			$mail->SMTPAuth   = true;
			$mail->Username   = SMTP_USERNAME;
			$mail->Password   = SMTP_PASSWORD;
			$mail->SMTPSecure = 'tls';
			$mail->Port       = SMTP_PORT;

			//Recipients
			$mail->setFrom('info@meetmagentonyc.com', 'MMNY Info');
			$mail->addAddress('sponsors@meetmagentonyc.com', 'MMNYC Sponsors');
			//$mail->addReplyTo('info@meetmagentonyc.com', 'MMNY Info');
			$mail->addReplyTo($_POST['email'], $_POST['firstname'] . ' ' . $_POST['lastname']);
			//$mail->addCC('cc@example.com');
			$mail->addBCC('aric.watson@gmail.com');

			//Content
			$mail->isHTML(true); 
			$mail->Subject = 'New Sponsor Request: ' . $data->email;
			$mail->Body    = "
				<p>A new sponsor interest form was submitted on the site.</p>

				Name: " . $data->first_name . ' ' . $data->last_name . "<br />
				Email: " . $data->email . "<br />
				Company: " . $data->company . "<br />
				Message: " . $data->message;

			$mail->AltBody = strip_tags($mail->Body);

			$mail->send();

		} catch (Exception $e) {
			error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
		}

	} // handleSponsorForm



	function handleContactForm($data) { 
		// backup data
		$data = new stdClass();
		$data->name = $_POST['name'];
		$data->email = $_POST['email'];
		$data->company = $_POST['company'];
		$data->message = $_POST['message'];
		$filename = FORM_SAVE_LOCATION . '/' . "contact-" . time() . ".json";
		file_put_contents($filename, json_encode($data));

		$mail = new PHPMailer\PHPMailer\PHPMailer();
		try {
			//Server settings
			$mail->SMTPDebug = false;
			$mail->isSMTP();
			$mail->AuthType   = 'LOGIN';
			$mail->Host       = SMTP_HOST;
			$mail->SMTPAuth   = true;
			$mail->Username   = SMTP_USERNAME;
			$mail->Password   = SMTP_PASSWORD;
			$mail->SMTPSecure = 'tls';
			$mail->Port       = SMTP_PORT;

			//Recipients
			$mail->setFrom('info@meetmagentonyc.com', 'MMNY Info');
			$mail->addAddress('info@meetmagentonyc.com', 'MMNYC Info');
			//$mail->addReplyTo('info@meetmagentonyc.com', 'MMNY Info');
			$mail->addReplyTo($_POST['email'], $_POST['name']);
			//$mail->addCC('cc@example.com');
			$mail->addBCC('aric.watson@gmail.com');

			//Content
			$mail->isHTML(true); 
			$mail->Subject = 'New Contact Request: ' . $data->email;
			$mail->Body    = "
				<p>A new contact form was submitted on the site.</p>

				Name: " . $data->name . "<br />
				Email: " . $data->email . "<br />
				Company: " . $data->company . "<br />
				Message: " . $data->message;

			$mail->AltBody = strip_tags($mail->Body);

			$mail->send();

		} catch (Exception $e) {
			error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
		}

	} // handleContactForm


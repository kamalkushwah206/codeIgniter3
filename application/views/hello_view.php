<!DOCTYPE html>
<html lang="hi">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $title; ?></title>
	<style>
		body {
			font-family: 'Segoe UI', Arial, sans-serif;
			background-color: #f0f2f5;
			color: #333;
			margin: 0;
			padding: 40px;
			display: flex;
			justify-content: center;
			align-items: center;
			height: 80vh;
		}
		.welcome-box {
			background: #fff;
			padding: 40px;
			border-radius: 10px;
			box-shadow: 0 10px 25px rgba(0,0,0,0.05);
			text-align: center;
			max-width: 450px;
			border-top: 6px solid #4f46e5;
		}
		h1 {
			color: #4f46e5;
			margin-bottom: 20px;
		}
		p {
			font-size: 1.1em;
			line-height: 1.6;
			color: #555;
		}
		.hint {
			background: #eef2ff;
			color: #4338ca;
			padding: 10px;
			border-radius: 5px;
			font-size: 0.9em;
			margin-top: 20px;
			display: inline-block;
		}
	</style>
</head>
<body>

	<div class="welcome-box">
		<h1><?php echo $heading; ?></h1>
		<p><?php echo $content; ?></p>
		
		<div class="hint">
			💡 URL के आखरी में अपना नाम बदलकर देखें!
		</div>
	</div>

</body>
</html>

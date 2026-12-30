<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
	<link rel="stylesheet" href="style.css">
</head>

<body>
	<?php include("header.php") ?>
	<?php include("menu.php") ?>
	<?php
		$_SESSION["login-state"]="false";
	?>
	<script type="text/javascript">
		alert("شما از حساب کاربری خود خارج شدید");
		location.replace("index.php");
	</script>
	<?php include("footer.php") ?>
</body>
</html>
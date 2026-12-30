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
		if(isset($_SESSION["login-state"]) && $_SESSION["login-state"]=="true")
				{
					?>
						<script type="text/javascript">
							alert("دسترسی شما به این صفحه مجاز نمی باشد شما قبلا وارد حساب کاربری خود شده اید");
							location.replace("index.php");
						</script>
					<?php
				}
	?>
		<form action="logindetail.php" method="post" class="frm">
			نام کاربری:<br><input type="text" name="username"><hr>
			کلمه عبور:<br><input type="password" name="password"><hr>
			<input type="submit" value="ورود ">&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" value="بازنشانی">
		</form>

	<?php include("footer.php") ?>
</body>
</html>
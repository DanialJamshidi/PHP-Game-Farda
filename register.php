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
<form action="registerdetail.php" method="post" class="frm">
			کد:<br><input name="code" type="text"><hr>
			نام:<br><input name="fname" type="text"><hr>
			نام خانوادگی:<br><input type="text" name="lname"><hr>
			نام کاربری:<br><input type="text" name="username"><hr>
			کلمه عبور:<br><input type="password" name="password"><hr>
			تکرار کلمه عبور:<br><input type="password" name="repassword"><hr>
			ایمیل:<br><input type="email" name="email"><hr>
			<input type="submit" value="ثبت نام">&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" value="بازنشانی">
		</form>

	<?php include("footer.php") ?>
</body>
</html>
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
	<div class="frm">
	<?php
		$code=$_POST["code"];
		$fname=$_POST["fname"];
		$lname=$_POST["lname"];
		$username=$_POST["username"];
		$password=$_POST["password"];
		$repassword=$_POST["repassword"];
		$email=$_POST["email"];
	if($password!=$repassword){
		?>
			<script type="text/javascript">
				alert("کلمه عبور و تکرار آن باید یکسان باشند");
				location.replace("register.php");
			</script>
		<?php
	}	
	
	if(isset($code) && !empty($code) && isset($fname) && !empty($fname) && isset($lname) && !empty($lname) && isset($username) && !empty($username) && isset($password) && !empty($password) && isset($repassword) && !empty($repassword) && isset($email) && !empty($email))
	{
		$link=mysqli_connect("localhost","root","","project_mysqli");
		if(mysqli_connect_errno()){
			?>
				<script type="text/javascript">
					alert("ارتباط با پایگاه داده برقرار نشد.");
					location.replace("register.php");
				</script>
		<?php
		}
		else{
			$query="INSERT INTO userstb(code,fname,lname,username,password,email,type) VALUES('$code','$fname','$lname','$username','$password','$email','0')";
			if(mysqli_query($link,$query))
			{
				?>
				<script type="text/javascript">
					alert("اطلاعات با موفقیت ذخیره شده.");
					location.replace("index.php");
				</script>
		<?php
			}
			else{
				?>
				<script type="text/javascript">
					alert("خطا در ذخیره سازی اطلاعات.");
					location.replace("register.php");
				</script>
		<?php
			}
		}
	}
	else
	{
		?>
			<script type="text/javascript">
				alert("برخی فیلدها مقدار دهی نشده اند.");
				location.replace("register.php");
			</script>
		<?php
	}	
	
	?>
	</div>
	<?php include("footer.php") ?>
</body>
</html>
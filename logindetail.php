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
		$username=$_POST["username"];
		$password=$_POST["password"];
	
	if(isset($username) && !empty($username) && isset($password) && !empty($password))
	{
		$link=mysqli_connect("localhost","root","","project_mysqli");
		if(mysqli_connect_errno()){
			?>
				<script type="text/javascript">
					alert("ارتباط با پایگاه داده برقرار نشد.");
					location.replace("login.php");
				</script>
		<?php
		}
		else{
			$query="SELECT * FROM userstb WHERE username='$username' AND password='$password'";
			$result=mysqli_query($link,$query);
			$row=mysqli_fetch_array($result);
			if($row)
			{
				
				$_SESSION["login-state"]="true";
				$_SESSION["usercode"]=$row['code'];
				$_SESSION["userfname"]=$row['fname'];
				$_SESSION["userlname"]=$row['lname'];
				if($row['type']==1)
				{
					$_SESSION["user-type"]="admin";
				}
				else{
					$_SESSION["user-type"]="public";
				}
				?>
				<script type="text/javascript">
					alert("شما به حساب کاربری خود وارد شدید");
					location.replace("index.php");
				</script>
		<?php
				
			}
			else{
				?>
				<script type="text/javascript">
					alert("نام کاربری یا کلمه عبور اشتباه می باشد.");
					location.replace("login.php");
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
				location.replace("login.php");
			</script>
		<?php
	}	
	
	?>
	</div>
	<?php include("footer.php") ?>
</body>
</html>
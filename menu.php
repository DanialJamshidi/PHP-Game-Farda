<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
	<link rel="stylesheet" href="style.css">
</head>

<body>
	<div class="menu">
		<ul>
			<li><a href="index.php">خانه</a></li>
			<li><a href="shop.php">فروشگاه</a></li>
			<?php
				if(isset($_SESSION["login-state"]) && $_SESSION["login-state"]=="true")
				{
					?>	
						<li><a href="exit.php">خروج</a></li>
			<?php
							if(isset($_SESSION["user-type"]) && $_SESSION["user-type"]=="admin")
								{
								?>	
									<li><a href="manage.php">مدیریت</a></li>	
									<li><a href="ok.php">سفارشات</a></li>
									
						<?php
							}
				}
			else{
				?>
				<li><a href="register.php">عضویت</a></li>
				<li><a href="login.php">ورود</a></li>
				<?php
			}
			?>
			<li><a href="#">درباره ما</a></li>
		</ul>
	</div>
</body>
</html>
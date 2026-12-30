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
		if(isset($_SESSION["login-state"]) && $_SESSION["login-state"]=="true" && $_SESSION["user-type"]=="admin")
				{
					?>
						<form action="managedetail.php" method="post" enctype="multipart/form-data" class="frm">
							کد کالا:<br><input name="codekala" type="text"><hr>
							نام کالا:<br><input name="namekala" type="text"><hr>
							قیمت کالا:<br><input type="text" name="pricekala"><hr>
							توضحات کالا:<br><input type="text" name="commentkala"><hr>
							عکس کالا:<br><input type="file" name="picturekala"><hr>
							<input type="submit" value="ثبت کالا" name="upload">&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" value="بازنشانی">
						</form>
	
						
					<?php
				}
		else{
			?>
				<script type="text/javascript">
							alert("دسترسی شما به این صفحه مجاز نمی باشد");
							location.replace("index.php");
				</script>
			<?php
		}
	?>
		
		

	<?php include("footer.php") ?>
</body>
</html>
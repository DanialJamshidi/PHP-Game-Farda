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
		$codef=$_POST["codef"];
	
	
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
			$query="DELETE FROM ordertb WHERE codef='$codef'";
			$result=mysqli_query($link,$query);
			if($result)
			{
				?>
				<script type="text/javascript">
					alert("سفارش مورد نظر حذف شد");
					location.replace("ok.php");
				</script>
		<?php
				
			}
		}
	
	
	?>
	</div>
	<?php include("footer.php") ?>
</body>
</html>
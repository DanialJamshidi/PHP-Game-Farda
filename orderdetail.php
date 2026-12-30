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
		$codecostomer=$_POST["codecostomer"];
		$fnamecostomer=$_POST["fnamecostomer"];
		$lnamecostomer=$_POST["lnamecostomer"];
		$addresscostomer=$_POST["addresscostomer"];
		$phonecostomer=$_POST["phonecostomer"];
		$codeprocostomer=$_POST["codeprocostomer"];
		$nameprocostomer=$_POST["nameprocostomer"];
		$priceprocostomer=$_POST["priceprocostomer"];
	
	
	if(isset($addresscostomer) && !empty($addresscostomer) && isset($phonecostomer) && !empty($phonecostomer))
	{
		$link=mysqli_connect("localhost","root","","project_mysqli");
		if(mysqli_connect_errno()){
			?>
				<script type="text/javascript">
					alert("ارتباط با پایگاه داده برقرار نشد.");
					location.replace("shop.php");
				</script>
		<?php
		}
		else{
			$query="INSERT INTO ordertb(codecostomer,fnamecostomer,lnamecostomer,addresscostomer,phonecostomer,codeprocostomer,nameprocostomer,priceprocostomer) VALUES('$codecostomer','$fnamecostomer','$lnamecostomer','$addresscostomer','$phonecostomer','$codeprocostomer','$nameprocostomer','$priceprocostomer')";
			if(mysqli_query($link,$query))
			{
				?>
				<script type="text/javascript">
					alert("خرید شما ثبت شد ");
					location.replace("shop.php");
				</script>
		<?php
			}
			else{
				?>
				<script type="text/javascript">
					alert("خطا در ذخیره سازی اطلاعات.");
					location.replace("shop.php");
				</script>
		<?php
			}
		}
	}
	else
	{
		?>
			<script type="text/javascript">
				alert("آدرس و شماره تماس گیرنده را وارد نمایید");
				location.replace("shop.php");
			</script>
		<?php
	}	
	
	?>
	</div>
	<?php include("footer.php") ?>
</body>
</html>
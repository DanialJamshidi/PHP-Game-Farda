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
	if(isset($_POST["upload"])){
		$filename=$_FILES["picturekala"]["name"];
		$tempname=$_FILES["picturekala"]["tmp_name"];
		$folder="picturekala/".$filename;
	}
		$codekala=$_POST["codekala"];
		$namekala=$_POST["namekala"];
		$pricekala=$_POST["pricekala"];
		$commentkala=$_POST["commentkala"];
		
	
	
	if(isset($codekala) && !empty($codekala) && isset($namekala) && !empty($namekala) && isset($pricekala) && !empty($pricekala) && isset($commentkala) && !empty($commentkala))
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
			$query="INSERT INTO kalatb(codekala,namekala,pricekala,commentkala,picturekala) VALUES('$codekala','$namekala','$pricekala','$commentkala','$filename')";
			if(mysqli_query($link,$query))
			{
				move_uploaded_file("$tempname","$folder");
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
					alert("خطا در ذخیره سازی کالا.");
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
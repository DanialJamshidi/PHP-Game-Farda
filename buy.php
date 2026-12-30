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
	$link=mysqli_connect("localhost","root","","project_mysqli");
			if(mysqli_connect_errno())
			{
				exit("خطا در برقراری ارتباط با پایگاه داده رخ داد".mysqli_connect_error());
			}
			$procode=0;
	if(isset($_GET["id"]))
		$procode=$_GET["id"];
			$query="SELECT * FROM kalatb WHERE codekala='$procode'";
			$result=mysqli_query($link,$query);
			$row=mysqli_fetch_array($result);
	?>
	<table style="width: 80%; margin: 20px auto;";border:"1px";>
		<tr>
			
			<td style="width: 33%;vertical-align: top;border-style: dotted dashed;text-align: center;">
				<h4 style="color: #FF0004;"><?php echo($row["namekala"]) ?></h4><br>
				قیمت کالا:<?php echo($row["pricekala"]) ?><br>
				کد کالا:<?php echo($row["codekala"]) ?><br>
				توضیحات کالا:<?php echo($row["commentkala"]) ?><br>
				<img src="picturekala/<?php echo($row["picturekala"]) ?>" style="width: 50%; height: 150px; border: 1px solid black;border-radius: 10px;"><br>
				<a href="order.php?id=<?php echo($row["codekala"]) ?>" style="text-decoration: none">خرید و ثبت نهایی</a>
			</td>
		</tr>	
		
	</table>
	<?php include("footer.php") ?>
</body>
</html>
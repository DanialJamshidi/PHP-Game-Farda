<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
	<link rel="stylesheet" href="stylesheet.css">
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
			$query="SELECT * FROM kalatb";
			$result=mysqli_query($link,$query);
			
	?>
	<table style="width: 100%";border:"1px";>
		<tr>
			<?php 
				$counter=0;
				while($row=mysqli_fetch_array($result)){
					$counter++;
					?>
			<td style="width: 33%;vertical-align: top;border-style: dotted dashed;text-align: center;">
				<h4 style="color: #FF0004;"><?php echo($row["namekala"]) ?></h4><br>
				قیمت کالا:<?php echo($row["pricekala"]) ?><br>
				کد کالا:<?php echo($row["codekala"]) ?><br>
				توضیحات کالا:<?php echo($row["commentkala"]) ?><br>
				<img src="picturekala/<?php echo($row["picturekala"]) ?>" style="width: 50%; height: 150px; border: 1px solid black;border-radius: 10px;"><br>
				<a href="buy.php?id=<?php echo($row["codekala"]) ?>" style="text-decoration: none">اطلاعات تکمیلی و خرید</a>
			</td>
			<?php
						if($counter%3==0)
							echo("</tr><tr>");
				}
						if($counter % 3 != 0)
							echo("</tr>");
			?>
		
	</table>
	<?php include("footer.php") ?>
</body>
</html>
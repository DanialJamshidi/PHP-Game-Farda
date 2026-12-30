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
			$query="SELECT * FROM ordertb";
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
				
				نام مشتری:<?php echo($row["fnamecostomer"]) ?><br>
				نام خانوادگی مشتری:<?php echo($row["lnamecostomer"]) ?><br>
				کد مشتری:<?php echo($row["codecostomer"]) ?><br>
				آدرس مشتری:<?php echo($row["addresscostomer"]) ?><br>
				شماره تماس مشتری:<?php echo($row["phonecostomer"]) ?><br>
				کد کالای خرید:<?php echo($row["codeprocostomer"]) ?><br>
				قیمت کالای خرید:<?php echo($row["priceprocostomer"]) ?><br>
				نام کالای خرید:<?php echo($row["nameprocostomer"]) ?><br>
				<hr>
				<form action="deldetail.php" method="post">
					کد فاکتور:<br><input type="text" value="<?php echo($row["codef"]) ?>" readonly="readonly" style="background-color: #7E7E7E" name="codef"><br>
					<input type="submit" value="حذف سفارش">
				</form>
				
			</td>
			<?php
						if($counter%3==0)
							echo("</tr><tr>");
				}
						if($counter%3!=0)
							echo("</tr>");
			?>
		
	</table>
	<?php include("footer.php") ?>
</body>
</html>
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
				<h4 style="color: #FF0004;">مشخصات کالای انتخاب شده</h4><br>
				<h4 style="color: #FF0004;"><?php echo($row["namekala"]) ?></h4><br>
				قیمت کالا:<?php echo($row["pricekala"]) ?><br>
				کد کالا:<?php echo($row["codekala"]) ?><br>
				توضیحات کالا:<?php echo($row["commentkala"]) ?><br>
				<img src="picturekala/<?php echo($row["picturekala"]) ?>" style="width: 50%; height: 150px; border: 1px solid black;border-radius: 10px;"><br>
			</td>
			
			<td style="width: 33%;vertical-align: top;border-style: dotted dashed;text-align: center;">
				<?php
					if(isset($_SESSION["login-state"]) && $_SESSION["login-state"]=="true")
					{
						?>
							<form action="orderdetail.php" method="post">
								کد مشتری:<br><input type="text" value="<?php echo($_SESSION["usercode"]);?>" readonly="readonly" style="background-color: #7E7E7E" name="codecostomer"><br>
								نام مشتری:<br><input type="text" value="<?php echo($_SESSION["userfname"]);?>" readonly="readonly" style="background-color: #7E7E7E" name="fnamecostomer" ><br>
								نام خانوادگی مشتری:<br><input type="text" value="<?php echo($_SESSION["userlname"]);?>" readonly="readonly" style="background-color: #7E7E7E" name="lnamecostomer" ><br>
								آدرس ارسال کالا:<br><input type="text" name="addresscostomer"><br>
								شماره تماس گیرنده کالا:<br><input type="text" name="phonecostomer"><br>
								کد کالا:<br><input type="text" value="<?php echo($row["codekala"]) ?>" readonly="readonly" style="background-color: #7E7E7E" name="codeprocostomer" ><br>
								نام کالا:<br><input type="text" value="<?php echo($row["namekala"]) ?>" readonly="readonly" style="background-color: #7E7E7E" name="nameprocostomer" ><br>
								قیمت کالا:<br><input type="text" value="<?php echo($row["pricekala"]) ?>" readonly="readonly" style="background-color: #7E7E7E" name="priceprocostomer" ><br>
								<hr>
								<input type="submit" value="تایید و خرید">&nbsp;&nbsp;&nbsp;<input type="reset" value="انصراف">
							</form>
						<?php
						
					?>
					
					
				<?php
					}
					else{
						?>
						<h4>برای ثبت خرید نهایی باید به حساب کاربری خود وارد شوید.</h4><br>
						<a href="login.php">ورود</a>&nbsp;&nbsp;<a href="register.php">ثبت نام</a>
				<?php
					}
				?>
			</td>
		</tr>	
		
	</table>
	<?php include("footer.php") ?>
</body>
</html>
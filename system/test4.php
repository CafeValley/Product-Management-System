<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";

/*
$SqlforName = "SELECT `orderno`,`accountname` FROM `customerdelaypayment` WHERE `active` = 0 ";
    $resultTName = mysqli_query($link, $SqlforName);
    while($rowName = mysqli_fetch_assoc($resultTName))
	{
		$var1 = $rowName['orderno'];
		$var2 = $rowName['accountname'];
		setupupdateusingorderno($var1,$var2);
	}
*/762
//14278
//14500
$newordercounter = 14501;
$SqlforName = "SELECT `orderid` FROM `orderdisanddate`  ";
$resultTName = mysqli_query($link, $SqlforName);
 while($rowName = mysqli_fetch_assoc($resultTName))
 {
	  $oldorderid = $rowName['orderid'];	 
	 if ($oldorderid > 14501)
	 {
		 echo " ";
	 }
 else 
 {


//
mysqli_query($link,"UPDATE `accountp` SET `orderno`=$newordercounter WHERE orderno = $oldorderid ");
mysqli_query($link,"UPDATE `productsells` SET `orderno`=$newordercounter WHERE orderno = $oldorderid");
mysqli_query($link,"UPDATE `customerdelaypayment` SET `orderno`=$newordercounter WHERE orderno = $oldorderid");
mysqli_query($link,"UPDATE `orderdisanddate` SET `orderid`=$newordercounter WHERE orderid = $oldorderid");
 $newordercounter += 1;
 }
 }
 
		
	
echo "Yo";
			
		//order0 used for closing
			//  $sqlgetsum = "SELECT sum(accountamount) as sum FROM `accountp` WHERE `accountroot` = 'مبيعات' and date(accountdate) < '2020-01-01' and orderno is not NULL ";
		//	$resultgetsum  = mysqli_query($link, $sqlgetsum);
      //     $rowgetsum     = mysqli_fetch_array($resultgetsum);
	//	  $TotalofYear= $rowgetsum['sum'];
		//profits
		//$endofyear    = date('Y-12-t');
		//$endofyear    = "2019-12-31";
		//2020-01-01 start of current year
		$totalof = "";
		/* this to store all the last year gains */
		 // $Sqlinside = "INSERT INTO `accountp`( `accountname`, `accountroot`, `method`, `accountdesc`, `accountamount`, `inorout`, `accountdate`,`user_namel`,`timedofa`) VALUES ('2019','profits','كاش','','$TotalofYear','12','$endofyear','System',now())";
		//mysqli_query($link,$Sqlinside);
		
		 /*
		echo "<br>";
		 echo $sqlkill = "SELECT `id`, `accountname`, `accountroot`, `method`, `accountdesc`, `accountamount`, `inorout`, `accountdate`, `orderno`, `user_namel`, `timedofa` FROM `accountp` WHERE `accountroot` = 'مبيعات' and date(accountdate) < '2020-01-01' and orderno is not NULL ";
		$resultkill  = mysqli_query($link, $sqlkill);
           while ($rowkill     = mysqli_fetch_array($resultkill))
		   {
			    echo "<br>";
			    $order = $rowkill['orderno'];
			   
			   //// 
			    mysqli_query($link,"DELETE FROM `productsells` WHERE `orderno` = $order");
			 
			    mysqli_query($link,"DELETE FROM `orderdisanddate` WHERE `orderid` = $order");
			    mysqli_query($link,"DELETE FROM `accountp` WHERE `accountroot` = 'مبيعات' and date(accountdate) < '2020-01-01' and  orderno = $order");
			 
			 
			   
			   }
			   */
			   //those are the order no's from which we need cash from them
 
/*
 SELECT orderno FROM `customerdelaypayment` WHERE `active` = 1 and `accountdate` < '2020-01-01 00:00:00' AND `orderno` IN (SELECT `orderid` FROM `orderdisanddate` WHERE `orderdate` < '2020-01-01 00:00:00') ORDER BY `accountname` ASC 


$sqlgetsum = "  SELECT `id`, `accountname`, `accountamount`, `inorout`, `accountdate`, `orderno`, `typepayment`, `active`, `user_namel`, `timedofa` FROM `customerdelaypayment` WHERE active = 1 and`accountdate` < '2020-01-01 00:00:00' ORDER BY `accountname` ASC 
";
			$resultgetsum  = mysqli_query($link, $sqlgetsum);
         while($rowgetsum     = mysqli_fetch_array($resultgetsum))
		 {
			 echo "<br>";
			 
			 echo $rowgetsum['accountname'];
			 echo $rowgetsum['inorout'];
			 echo $rowgetsum['accountamount'];
		 }
*/		 
		?>
		
		
		
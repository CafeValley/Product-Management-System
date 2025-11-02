<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";

//this was made for the active cutomer delelaypayments done ! - fixED!

// $SqlforName = "SELECT `orderno`,`accountname` FROM `customerdelaypayment` WHERE `active` = 0 ";
//     $resultTName = mysqli_query($link, $SqlforName);
//     while($rowName = mysqli_fetch_assoc($resultTName))
// 	{
// 		$var1 = $rowName['orderno'];
// 		$var2 = $rowName['accountname'];
// 		setupupdateusingorderno($var1,$var2);
// 	}

			
		//order0 used for closing
		// 	 $sqlgetsum = "SELECT sum(accountamount) as sum FROM `accountp` WHERE `accountroot` = 'مبيعات' and date(accountdate) between '2024-01-19'  and  '2025-2-07' and orderno is not NULL ";
		// 	$resultgetsum  = mysqli_query($link, $sqlgetsum);
        //   $rowgetsum     = mysqli_fetch_array($resultgetsum);
		//   echo $TotalofYear= $rowgetsum['sum'];

		//profits
		//$endofyear    = date('Y-12-t');
		//$endofyear    = "2019-12-31";
		//2020-01-01 start of current year
		//$totalof = "";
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

//step 1 
//$sqlgetsum = "delete FROM `accountp` WHERE `accountroot` = 'رواتب' ";
//$resultgetsum  = mysqli_query($link, $sqlgetsum);


// $sqlgetsum = "delete FROM `accountp` WHERE `accountroot` = 'منصرفات' ";
// $resultgetsum  = mysqli_query($link, $sqlgetsum);

// $sqlgetsum = "delete FROM `accountp` WHERE `accountroot` = 'مبيعات' ";
// $resultgetsum  = mysqli_query($link, $sqlgetsum);


// $sqlgetsum = "delete FROM `orderdisanddate` WHERE `orderid` not in (SELECT orderno FROM customerdelaypayment ) ";
// $resultgetsum  = mysqli_query($link, $sqlgetsum);

// $sqlgetsum = "delete FROM `productsells` WHERE `orderno` not in (SELECT orderno FROM customerdelaypayment ) ";
// $resultgetsum  = mysqli_query($link, $sqlgetsum);

// $sqlgetsum = "delete FROM `accountp` WHERE `accountroot` = 'profits' ";
// $resultgetsum  = mysqli_query($link, $sqlgetsum);

// $sqlgetsum = "UPDATE ordercount SET `orderid` = 1 ; ";
// $resultgetsum  = mysqli_query($link, $sqlgetsum);


//manual insert in payment accountp 
//جملة أرباح من ١٩/١/٢٠٢٤ الي ٧/٢/٢٠٢٥
//266,642,410
//


?>
		
		
		
<?php require_once "config.php";
require_once "checkiffromup.php"; 

$currentpage = 'productpaymentdelay.php';

print_r($_POST);

$customerid = $_POST['customerdelayid'];	
$customername = customeridtonameDpayment($customerid);
redirectcheckcustomername($customerid,$currentpage);

$accountname   = $_POST['accountname'];
$amountpayed   = $_POST['amountpayed']; 
$typeofpayment = $_POST['typepayment'];
$soldate       = changedateformate(Eatdayformat($_POST['Day'],$_POST['Month'],$_POST['Year']));
redirectcheckdate($soldate,$currentpage);
$inorout       = $_POST['inotout']; 

$totalamountpayed = $amountpayed; 

$ordernop         = getorderDpayment($customername);
$totalwanted      = gettotalwantedDpayment($customername,$ordernop);
$totalofpayed     = gettotalpayedDpayment($customername,$ordernop);
$totalofremeing   = gettotalrememDpayment($customername,$ordernop);
$lastpayedamount  = lastpayedDpayedpayment($customername,$ordernop);
$lastwantamount   = lastwantedDpayedpayment($customername,$ordernop);
$reming           = lastremingDpayedpayment($customername,$ordernop);
$gettotaloffirstporder = gettotalpayedorderDpayment($customername,$ordernop);
$gettotaloffirstworder = gettotalwantedorderDpayment($customername,$ordernop);


//to check for total wanted vs the amount from the form
if ($totalofremeing >= $totalamountpayed)
{
	//stop of loop
	//case there is more than just this order (to complete or to add part of it)
	while($totalamountpayed > 0)
	{
	
	if ($totalamountpayed <= $reming)
	{
		$amountinsidethesql = $totalamountpayed;
		//create an sql to insert the amount
		//add sql to set actives 
		echo "<br>";
		echo $Sqlinside = "INSERT INTO `customerdelaypayment`(`accountname`, `accountamount`, `inorout`, `accountdate`, `orderno`, `typepayment`, `active`, `user_namel`, `timedofa`) VALUES ('$customername','$amountinsidethesql','$inorout','$soldate','$ordernop','$typeofpayment','1','$suser_name',now())";
		echo "<br>";
		mysqli_query($link,$Sqlinside);
		echo "<br>";
		echo $reming;
		echo "<br>";
		if ($totalamountpayed == $reming || $reming == 0 || $reming < 1)
		{
			setupupdateusingorderno($ordernop,$customername);
			echo "dive i am in";
		}
		$totalamountpayed = 0;
	}
	
	//on going body for loop
	//case will run 1 time to add the new in cash
	if ($totalamountpayed > $reming)
	{
		//$totalamountpayed will be the new totalamount at the rear of body
		$reming = lastremingDpayedpayment($customername,$ordernop);
		$totalamountpayed = $totalamountpayed - $reming;
		$amountinsidethesql = $reming;
		
		////create an sql to insert the amount
		//active set
		echo "<br>";
		echo $Sqlinside = "INSERT INTO `customerdelaypayment`(`accountname`, `accountamount`, `inorout`, `accountdate`, `orderno`, `typepayment`, `active`, `user_namel`, `timedofa`) VALUES ('$customername','$amountinsidethesql','$inorout','$soldate','$ordernop','$typeofpayment','1','$suser_name',now())";
	echo "<br>";
		mysqli_query($link,$Sqlinside );
		setupupdateusingorderno($ordernop,$customername);
				//*note -> because the last order was complete
		//changing the order no 
		$ordernop = getorderDpayment($customername);
		$reming = lastremingDpayedpayment($customername,$ordernop);
	
	}
	}
}
else 
{
	redirectextrapay($currentpage);
}
//

//ShowinaLine($qauntnonew);
//ShowinaLine($Sqlquanchange);

header ('Location:productpaymentdelay.php?RID='.$customername);
?>
<?php
require_once "solotheconnection.php";
function listofusersdelay($Par = NULL)
{
    global $link;
    ?>
    <select name="customerdelayid" class="form-control">
        <?php if (isset($Par)) { ?>
            <option value='nothing'>اسم العميل</option>
        <?php } else { ?>
            <option selected value='nothing'>اسم العميل</option>
        <?php }
        $SqlMember = mysqli_query($link, "SELECT `id`,`accountname` FROM `customerdelaypayment` where `inorout` = '23' and `active` = 1 order by `accountname` ASC  ");
        $SqlMemberCount = mysqli_num_rows($SqlMember);
        if ($SqlMemberCount > 0) {
            while ($SqlMemberReturn = mysqli_fetch_array($SqlMember)) {
                $MemberId = $SqlMemberReturn['id'];
                $MemberName = $SqlMemberReturn['accountname'];
				if ($lastone == $MemberName)
				{
					echo "";
				}
			else 
			{
                if ($MemberId == $Par) { ?>
                    <option selected value='<?php echo $MemberId; ?>'><?php echo $MemberName; ?></option>
                <?php } ?>
                <option value='<?php echo $MemberId; ?>'><?php echo $MemberName; ?></option>
            <?php 
			$lastone = $MemberName;
			}
			}
			
        } ?>
    </select>
<?php 
}
function listofusersdelayenhanced($Par = NULL)
{
    global $link;
    ?>
    <select name="customerdelayname" class="form-control">
        <?php if (isset($Par)) { ?>
            <option value='nothing'>اسم العميل</option>
        <?php } else { ?>
            <option selected value='nothing'>اسم العميل</option>
        <?php }
        $SqlMember = mysqli_query($link, "SELECT distinct(`accountname`) as accountname FROM `customerdelaypayment` where `inorout` = '23'  order by `accountname` ASC  ");
        $SqlMemberCount = mysqli_num_rows($SqlMember);
        if ($SqlMemberCount > 0) {
            while ($SqlMemberReturn = mysqli_fetch_array($SqlMember)) {
                $MemberName = $SqlMemberReturn['accountname'];
                if (strcmp($MemberName,$Par) == 0) { ?>
                    <option selected value='<?php echo $MemberName; ?>'><?php echo $MemberName; ?></option>
                <?php } else { ?>
                <option value='<?php echo $MemberName; ?>'><?php echo $MemberName; ?></option>
            <?php } }
        } ?>
    </select>
<?php 
}

function customeridtonameDpayment($idco)
{
    global $link;
    $SqlforName = "SELECT `id`, `accountname` FROM `customerdelaypayment`  where `id` = '$idco' ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['accountname'];
    return ($name);
}
//$customerid
//SELECT `id`, `accountname`, `accountamount`, `inorout`, `accountdate`, `orderno`, `typepayment`, `active`, `user_namel`, `timedofa` FROM `customerdelaypayment` WHERE 1
//SELECT sum(`accountamount`) FROM `customerdelaypayment` WHERE `active` = 1 and `inorout` = '12'
    //total payed
//



//from total what's left 
function lastremingDpayedpayment($customername,$orderno)
{
    $varlastwanted = lastwantedDpayedpayment($customername,$orderno);
    $varlastpayed  = lastpayedDpayedpayment($customername,$orderno);
    $varreming     = $varlastwanted - $varlastpayed;
    return ($varreming);
}

//lastpayed
function lastpayedDpayedpayment($customername,$orderno)
{
    global $link;
    $SqlforName = "SELECT sum(`accountamount`) as accountamount FROM `customerdelaypayment` WHERE orderno = '$orderno' and `active` = 1 and `inorout` = '12' and `accountname` = '$customername'  order by `id`limit 1 ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['accountamount'];
    return ($name);
}

//lastwanted
function lastwantedDpayedpayment($customername,$orderno)
{
    global $link;
    $SqlforName = "SELECT `accountamount` FROM `customerdelaypayment` WHERE orderno = '$orderno' and `active` = 1 and `inorout` = '23' and `accountname` = '$customername'  order by `id`limit 1 ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['accountamount'];
    return ($name);
}

//total reminding for a customer 
function gettotalrememDpayment($customername)
{
    global $link;
    $varwanted = gettotalwantedDpayment($customername);
    $varpayed  = gettotalpayedDpayment($customername);
    $vartotal  = $varwanted - $varpayed; 
   return ($vartotal);
}

//total amount payed
function gettotalpayedDpayment($customername)
{
    global $link;
    $SqlforName = "SELECT sum(`accountamount`) as accmount FROM `customerdelaypayment` WHERE `active` = 1 and `inorout` = '12' and `accountname` = '$customername' ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['accmount'];
    return ($name);
}

    //total wanted
function gettotalwantedDpayment($customername)
{
    global $link;
    $SqlforName = "SELECT sum(`accountamount`) as accmount FROM `customerdelaypayment` WHERE `active` = 1 and `inorout` = '23' and `accountname` = '$customername' ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['accmount'];
    return ($name);
}

//get the first orderno
function getorderDpayment($customername)
{
    global $link;
    $SqlforName = "SELECT `orderno` FROM `customerdelaypayment` WHERE `active` = 1 and `accountname` = '$customername'  order by `id`limit 1 ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['orderno'];
    return ($name);
}

//after getting the first order check the amount
function getamountfromorderpDpayment($orderidp,$customername)
{
    global $link;
    $SqlforName = "SELECT `accountamount` FROM `customerdelaypayment` WHERE `orderno` = $orderidp and  `inorout` = '23' and `active` = 1 and `accountname` = '$customername' ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['accountamount'];
    return ($name);
}

//changed states to payed
function setupupdateusingorderno($orderidp,$customername)
{
    global $link;
    $SqlforName = "UPDATE `customerdelaypayment` SET `active` = 0 WHERE `orderno` = $orderidp  and `active` = 1 and `accountname` = '$customername' ";
    mysqli_query($link, $SqlforName);
	
	$Sqlselect = "SELECT `id`, `accountname`, `accountamount`, `inorout`, `accountdate`, `orderno`, `typepayment`, `active`, `user_namel`, `timedofa` FROM `customerdelaypayment` WHERE `orderno` = $orderidp  and `active` = 0 and `accountname` = '$customername' and `inorout` = '12'";
   
	$resultTName = mysqli_query($link, $Sqlselect);
    while ($rowName = mysqli_fetch_assoc($resultTName))
	{
		$accountroot   = "مبيعات";
		$method        = $rowName['typepayment'];	
		$accountamount = $rowName['accountamount'];
		$accountdate   = $rowName['accountdate'];
		$user_namel    = $rowName['user_namel'];
	
	 $Sqlinside = "INSERT INTO `accountp`( `accountname`, `accountroot`, `method`, `accountdesc`, `accountamount`, `inorout`, `accountdate`,`orderno`,`user_namel`,`timedofa`) VALUES ('$customername','$accountroot','$method','','$accountamount','12','$accountdate','$orderidp','$user_namel',now())";

		mysqli_query($link,$Sqlinside);
	}
	
	 $Sqldelete = "delete from `customerdelaypayment` WHERE `orderno` = $orderidp  and `active` = 0 and `accountname` = '$customername' ";
	mysqli_query($link,$Sqldelete);
	
//
// 



 // 
		
		
		// delete from `customerdelaypayment` WHERE `orderno` = $orderidp  and `active` = 0 and `accountname` = '$customername'
}


//total amount payed
function gettotalpayedorderDpayment($customername,$orderno)
{
    global $link;
    $SqlforName = "SELECT sum(`accountamount`) as accmount FROM `customerdelaypayment` WHERE `orderno` =$orderno  and `inorout` = '12' and `accountname` = '$customername' ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['accmount'];
    return ($name);
}

    //total wanted
function gettotalwantedorderDpayment($customername,$orderno)
{
    global $link;
    $SqlforName = "SELECT sum(`accountamount`) as accmount FROM `customerdelaypayment` WHERE `orderno` =$orderno and `inorout` = '23' and `accountname` = '$customername' ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['accmount'];
    return ($name);
}
function gettotalreadwantedordercheckDpayment($customername)
{
    global $link;
    $SqlforName = "SELECT sum(`accountamount`) as accmount FROM `customerdelaypayment` WHERE active = 1 and `inorout` = '12' and `accountname` = '$customername' ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['accmount'];
    if (empty($name))
        return (0);
    return ($name);
}
function gettotalwantedordercheckDpayment($customername)
{
    global $link;
    $SqlforName = "SELECT sum(`accountamount`) as accmount FROM `customerdelaypayment` WHERE active = 1 and `inorout` = '23' and `accountname` = '$customername' ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['accmount'];
    return ($name);
}


function ordertoknnowifitspayed($idop)
{
    
}


?>
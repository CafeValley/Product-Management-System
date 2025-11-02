<?php
require_once "solotheconnection.php";

function spacingformat($i)
{
    for ($s = 0; $s < $i; $s++)
        echo "&nbsp;";
}

/*
 * takes the fees and the % of its discount and returns
 * the amount after the discount
  example echo CalaDiscount(300,50);
 * */
function CalaDiscount($DiscountValue, $DiscountPer)
{
    $DiscountPer = preg_replace('/[^0-9]/', '', $DiscountPer);
    if ($DiscountPer == 0) {
        return ($DiscountValue);
    }
    $DiscountMin = ($DiscountValue * $DiscountPer) / 100;
    $TotalPayAfterDis = $DiscountValue - $DiscountMin;
    return ($TotalPayAfterDis);
}

/*in this function input the student id , and gives back the
cash that required out of him ,





/*example $DaysSpentAF = dateDifference($today , $GroupStartedDay , $differenceFormat = '%a');
*/

//********************************************************** *//
//here to call the date functions to the main run of config
//********************************************************* */
require_once "funcontrolpages.php";
require_once "funrealtedate.php";
require_once "funrealtedisplay.php";
require_once "funrealtenumber.php";
require_once "fundelayrelated.php";
require_once "fundelayrelatedmanf.php";



/*
return the id for the user and displays all the names
for each user
*/


function listofusers($Par = NULL)
{
    global $link;
    ?>
    <select name="userid" class="form-control">
        <?php if (isset($Par)) { ?>
            <option value='nothing'>اسم المستخدم</option>
        <?php } else { ?>
            <option selected value='nothing'>اسم المستخدم</option>
        <?php }
        $SqlMember = mysqli_query($link, "SELECT `M_id`, `M_name`, `M_password` FROM `members`  order by `M_name` ASC  ");
        $SqlMemberCount = mysqli_num_rows($SqlMember);
        if ($SqlMemberCount > 0) {
            while ($SqlMemberReturn = mysqli_fetch_array($SqlMember)) {
                $MemberId = $SqlMemberReturn['M_id'];
                $MemberName = $SqlMemberReturn['M_name'];
                if ($MemberId == $Par) { ?>
                    <option selected value='<?php echo $MemberId; ?>'><?php echo $MemberName; ?></option>
                <?php } else { ?>
                    <option value='<?php echo $MemberId; ?>'><?php echo $MemberName; ?></option>
                <?php }
            }
        } ?>
    </select>
    <?php
}


function listofsuppliers($Par = NULL)
{
    global $link;
    ?>
    <select name="manf_id" class="form-control">
        <?php if (isset($Par)) { ?>
            <option value='nothing'>اسم المورد</option>
        <?php } else { ?>
            <option selected value='nothing'>اسم المورد</option>
        <?php }
        $SqlMember = mysqli_query($link, "SELECT `id`, `manname`, `moblie`, `address`, `detalis` FROM `manfactuer` order by `manname` ASC  ");
        $SqlMemberCount = mysqli_num_rows($SqlMember);
        if ($SqlMemberCount > 0) {
            while ($SqlMemberReturn = mysqli_fetch_array($SqlMember)) {
                $MemberId = $SqlMemberReturn['id'];
                $MemberName = $SqlMemberReturn['manname'];
                if ($MemberId == $Par) { ?>
                    <option selected value='<?php echo $MemberId; ?>'><?php echo $MemberName; ?></option>
                <?php } ?>
                <option value='<?php echo $MemberId; ?>'><?php echo $MemberName; ?></option>
            <?php }
        } ?>
    </select>
<?php }

function listofcata($Par = NULL)
{
    global $link;
    ?>
    <select name="cataid" class="form-control">
        <?php if (isset($Par)) { ?>
            <option value='0'>اسم الصنف</option>
        <?php } else { ?>
            <option selected value='0'>اسم الصنف</option>
        <?php }
        $sqlcataquery = mysqli_query($link, "SELECT `id`, `cname` FROM `productcategory` order by `cname` ASC  ");
        $sqlcatacount = mysqli_num_rows($sqlcataquery);
        if ($sqlcatacount > 0) {
            while ($SqlcataReturn = mysqli_fetch_array($sqlcataquery)) {
                $cataId = $SqlcataReturn['id'];
                $cataName = $SqlcataReturn['cname'];
                if ($cataId == $Par) {
                    ?>
                    <option selected value='<?php echo $cataId; ?>'><?php echo $cataName; ?></option>
                    <?php
                } else {
                    ?>
                    <option value='<?php echo $cataId; ?>'><?php echo $cataName; ?></option>
                    <?php
                }
            }
        } ?>
    </select> <?php
}

function listofproname($Par = NULL)
{
    global $link;
    ?>
    <select name="pnameid" class="form-control">
        <?php if ($Par != "NULL") { ?>
            <option value='nothing'>اسم المنتج</option>
        <?php } else { ?>
            <option selected value='nothing'>اسم المنتج</option>
        <?php }
        $sqlcataquery = mysqli_query($link, "SELECT `id`, `pname` FROM `productname`  order by `pname` ASC  ");
        $sqlcatacount = mysqli_num_rows($sqlcataquery);
        if ($sqlcatacount > 0) {

            while ($SqlcataReturn = mysqli_fetch_array($sqlcataquery)) {

                $pnameId = $SqlcataReturn['id'];
                $apname = $SqlcataReturn['pname'];
                if ($pnameId == $Par) {
                    ?>
                    <option selected value='<?php echo $pnameId; ?>'><?php echo $apname; ?></option>
                    <?php
                }
                ?>
                <option value='<?php echo $pnameId; ?>'><?php echo $apname; ?></option>
                <?php

            }
        } ?>
    </select> <?php
}


function listofpronamebox($Par = NULL)
{
    global $link;
    $SqlCommandForCFe = "SELECT `id`, `pname` FROM `productname` order by `pname` ";
    $CheckIfHereInF = mysqli_query($link, $SqlCommandForCFe);
    $countd = 0;
    while ($CheckIfReturnInF = mysqli_fetch_array($CheckIfHereInF)) {

        $studentname = $CheckIfReturnInF['pname'];
        if ($countd == 0) { ?>
            <datalist id="cars">
                <?php
                $countd++;
        } ?>
            <option><?php echo $studentname; ?></option>
            <?php
    }
}

function listofcatanamebox($Par = NULL)
{
    global $link;
    $SqlCommandForCFe = "SELECT DISTINCT(`cname`) as cname FROM `productcategory` order by `cname` ";
    $CheckIfHereInF = mysqli_query($link, $SqlCommandForCFe);
    $countd = 0;
    while ($CheckIfReturnInF = mysqli_fetch_array($CheckIfHereInF)) {

        $studentname = $CheckIfReturnInF['cname'];
        if ($countd == 0) { ?>
                <datalist id="cars2">
                    <?php
                    $countd++;
        } ?>
                <option><?php echo $studentname; ?></option>
                <?php
    }
    ?>
        </datalist>
        <?php
}

function datalistforpaymentcus($Par = NULL)
{
    global $link;
    //
    $SqlCommandForCFe = "SELECT DISTINCT(`accountname`) as accountname FROM `accountp` where `accountroot` = 'زبون' order by accountname ";
    $CheckIfHereInF = mysqli_query($link, $SqlCommandForCFe);
    $countd = 0;
    while ($CheckIfReturnInF = mysqli_fetch_array($CheckIfHereInF)) {

        $studentname = $CheckIfReturnInF['accountname'];
        if ($countd == 0) { ?>
                <datalist id="accountname">
                    <?php
                    $countd++;
        } ?>
                <option><?php echo $studentname; ?></option>
                <?php
    }
    ?>
        </datalist>
        <?php
}
function datalistforpaymentprofit($Par = NULL)
{
    global $link;
    //
    $SqlCommandForCFe = "SELECT DISTINCT(`accountname`) as accountname FROM `accountp` where `accountroot` = 'profits' order by accountname ";
    $CheckIfHereInF = mysqli_query($link, $SqlCommandForCFe);
    $countd = 0;
    while ($CheckIfReturnInF = mysqli_fetch_array($CheckIfHereInF)) {

        $studentname = $CheckIfReturnInF['accountname'];
        if ($countd == 0) { ?>
                <datalist id="accountname">
                    <?php
                    $countd++;
        } ?>
                <option><?php echo $studentname; ?></option>
                <?php
    }
    ?>
        </datalist>
        <?php
}
function datalistforpaymentexloans($Par = NULL)
{
    global $link;
    //
    $SqlCommandForCFe = "SELECT DISTINCT(`accountname`) as accountname FROM `accountp` where `accountroot` = 'externalloan' order by accountname ";
    $CheckIfHereInF = mysqli_query($link, $SqlCommandForCFe);
    $countd = 0;
    while ($CheckIfReturnInF = mysqli_fetch_array($CheckIfHereInF)) {

        $studentname = $CheckIfReturnInF['accountname'];
        if ($countd == 0) { ?>
                <datalist id="accountname">
                    <?php
                    $countd++;
        } ?>
                <option><?php echo $studentname; ?></option>
                <?php
    }
    ?>
        </datalist>
        <?php
}
function datalistforpaymentCars($Par = NULL)
{
    global $link;
    //
    $SqlCommandForCFe = "SELECT DISTINCT(`accountname`) as accountname FROM `accountp` where `accountroot` = 'العربات' order by accountname ";
    $CheckIfHereInF = mysqli_query($link, $SqlCommandForCFe);
    $countd = 0;
    while ($CheckIfReturnInF = mysqli_fetch_array($CheckIfHereInF)) {

        $studentname = $CheckIfReturnInF['accountname'];
        if ($countd == 0) { ?>
                <datalist id="accountname">
                    <?php
                    $countd++;
        } ?>
                <option><?php echo $studentname; ?></option>
                <?php
    }
    ?>
        </datalist>
        <?php
}

function datalistforpaymentGasStation($Par = NULL)
{
    global $link;
    //
    $SqlCommandForCFe = "SELECT DISTINCT(`accountname`) as accountname FROM `accountp` where `accountroot` = 'محطة الوقود' order by accountname ";
    $CheckIfHereInF = mysqli_query($link, $SqlCommandForCFe);
    $countd = 0;
    while ($CheckIfReturnInF = mysqli_fetch_array($CheckIfHereInF)) {

        $studentname = $CheckIfReturnInF['accountname'];
        if ($countd == 0) { ?>
                <datalist id="accountname">
                    <?php
                    $countd++;
        } ?>
                <option><?php echo $studentname; ?></option>
                <?php
    }
    ?>
        </datalist>
        <?php
}
function datalistforpaymentLoens($Par = NULL)
{
    global $link;
    //
    $SqlCommandForCFe = "SELECT DISTINCT(`accountname`) as accountname FROM `accountp` where `accountroot` = 'سلفية' order by accountname ";
    $CheckIfHereInF = mysqli_query($link, $SqlCommandForCFe);
    $countd = 0;
    while ($CheckIfReturnInF = mysqli_fetch_array($CheckIfHereInF)) {

        $studentname = $CheckIfReturnInF['accountname'];
        if ($countd == 0) { ?>
                <datalist id="accountname">
                    <?php
                    $countd++;
        } ?>
                <option><?php echo $studentname; ?></option>
                <?php
    }
    ?>
        </datalist>
        <?php
}
function datalistforpaymentExpences($Par = NULL)
{
    global $link;
    //
    $SqlCommandForCFe = "SELECT DISTINCT(`accountname`) as accountname FROM `accountp` where `accountroot` = 'منصرفات' order by accountname ";
    $CheckIfHereInF = mysqli_query($link, $SqlCommandForCFe);
    $countd = 0;
    while ($CheckIfReturnInF = mysqli_fetch_array($CheckIfHereInF)) {

        $studentname = $CheckIfReturnInF['accountname'];
        if ($countd == 0) { ?>
                <datalist id="accountname">
                    <?php
                    $countd++;
        } ?>
                <option><?php echo $studentname; ?></option>
                <?php
    }
    ?>
        </datalist>
        <?php
}
function datalistforpaymentSalarys($Par = NULL)
{
    global $link;
    //
    $SqlCommandForCFe = "SELECT DISTINCT(`accountname`) as accountname FROM `accountp` where `accountroot` = 'رواتب' order by accountname ";
    $CheckIfHereInF = mysqli_query($link, $SqlCommandForCFe);
    $countd = 0;
    while ($CheckIfReturnInF = mysqli_fetch_array($CheckIfHereInF)) {

        $studentname = $CheckIfReturnInF['accountname'];
        if ($countd == 0) { ?>
                <datalist id="accountname">
                    <?php
                    $countd++;
        } ?>
                <option><?php echo $studentname; ?></option>
                <?php
    }
    ?>
        </datalist>
        <?php
}

function listofmannamebox($Par = NULL)
{
    global $link;
    $SqlCommandForCFe = "SELECT  DISTINCT(`manfname`) as manfname FROM `manfacdelaypayment` order by `manfname` ";
    $CheckIfHereInF = mysqli_query($link, $SqlCommandForCFe);
    $countd = 0;
    while ($CheckIfReturnInF = mysqli_fetch_array($CheckIfHereInF)) {

        $studentname = $CheckIfReturnInF['manfname'];
        if ($countd == 0) { ?>
                <datalist id="cars">
                    <?php
                    $countd++;
        } ?>
                <option><?php echo $studentname; ?></option>
                <?php
    }
}


//need a page for the main up up bar
//function thereismail
//function thereistask

function the3selects()
{
    ?>

            <div class="form-group">

                <div class="col-sm-10">
                    <?php listofproname(); ?>
                </div>
                <label for="inputEmail3" class="col-sm-2 control-label">اسم المنتج </label>
            </div>

            <div class="form-group">

                <div class="col-sm-10">
                    <?php listofcata(); ?>
                </div>
                <label for="inputPassword3" class="col-sm-2 control-label">صف المنتج</label>
            </div>
            <?php
}

function the3selectsbox()
{
    ?>

            <div class="form-group">

                <div class="col-sm-10">
                    <input name="proudctnameboxselect" type="text" list="cars" class="form-control" />

                    <?php listofpronamebox(); ?>
                </div>
                <label for="inputEmail3" class="col-sm-2 control-label">اسم المنتج </label>
            </div>

            <div class="form-group">

                <div class="col-sm-10">
                    <input name="proudctnameboxselect2" type="text" list="cars2" class="form-control" />

                    <?php listofcatanamebox(); ?>
                </div>
                <label for="inputPassword3" class="col-sm-2 control-label">صف المنتج</label>
            </div>
            <?php
}
function useridtoname($id)
{
    global $link;
    $SqlforName = "SELECT `M_name` FROM `members`  where `M_id` = '$id' ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['M_name'];
    return ($name);
}
function manfidtoname($idm)
{
    global $link;
    $SqlforName = "SELECT `manname` FROM `manfactuer` WHERE `id` = '$idm' ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['manname'];
    return ($name);
}
function productidtoname($idp)
{
    global $link;
    $SqlforName = "SELECT `pname` FROM `productname` WHERE `id` = '$idp' ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['pname'];
    return ($name);
}

function getlastid()
{
    global $link;
    $SqlforName = "SELECT max(`id`) as maxid FROM `productname`  ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['maxid'];
    if (empty($name))
        return (1);
    return ($name);
}

function getlastorder()
{
    global $link;
    $thelastcount = getlastorder_max();
    $thelastcount += 1;
    $SqlforName = "UPDATE `ordercount` SET `orderid` = '$thelastcount' ";
    mysqli_query($link, $SqlforName);

    $maxoforder = getlastorder_max();
    $thecount = 1;
    $result2 = mysqli_query($link, "SELECT distinct(`orderno`) as orderno FROM `productsells` ");
    while ($row = mysqli_fetch_assoc($result2)) {
        $orderno[] = $row['orderno'];
    }
    foreach ($orderno as $orderforeach) {

        if (in_array($thecount, $orderno)) {
            echo " ";
        } else {
            return ($thecount);
        }
        $thecount += 1;
    }
    while ($thecount <= $maxoforder) {
        if (in_array($thecount, $orderno)) {
            echo " ";
        } else {
            return ($thecount);
            echo "<br>";
        }
        $thecount += 1;
    }
    if ($thecount == 1) {
        $thecount += 1;
        return ($thecount);
    }
}

function getlastorder_max()
{
    global $link;
    $SqlforName = "SELECT max(`orderid`) as maxid FROM `ordercount` ";
    $resultTName = mysqli_query($link, $SqlforName);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['maxid'];
    if (empty($name))
        return (1);
    return ($name);
}

function old_orderadding()
{
    global $link;
    $thelastcount = getlastorder();
    $thelastcount += 1;
    $SqlforName = "UPDATE `ordercount` SET `orderid` = '$thelastcount' ";
    mysqli_query($link, $SqlforName);

    return ($thelastcount);
}
function orderadding()
{
    echo " ";
}

function ordersubing()
{
    echo " ";
}
function old_ordersubing()
{
    global $link;
    $thelastcount = getlastorder();
    $thelastcount -= 1;
    if ($thelastcount == 0)
        $thelastcount = 1;
    $SqlforName = "UPDATE `ordercount` SET `orderid` = '$thelastcount' ";
    mysqli_query($link, $SqlforName);

    return ($thelastcount);
}

function getprincefromproductid($idp, $idc)
{
    global $link;
    $stmt = mysqli_prepare($link, "SELECT pricetobesold FROM `productprice` WHERE `active` = 1 and `idprod` = ? and `cataid` = ?");
    mysqli_stmt_bind_param($stmt, "ii", $idp, $idc);
    mysqli_stmt_execute($stmt);
    $resultTName = mysqli_stmt_get_result($stmt);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName['pricetobesold'];
    return ($name);
}

function getlimmitquantit($idp, $idc)
{
    global $link;
    $stmt = mysqli_prepare($link, "SELECT `limitnumber` FROM `productquantitlimit` WHERE `cataid` = ? and `idprod` = ?");
    mysqli_stmt_bind_param($stmt, "ii", $idc, $idp);
    mysqli_stmt_execute($stmt);
    $resulttype = mysqli_stmt_get_result($stmt);
    $rowtype = mysqli_fetch_array($resulttype);
    $pname = $rowtype ? $rowtype['limitnumber'] : null;
    return ($pname);
}


function getqantityfromids($idp, $idc)
{
    global $link;
    $stmt = mysqli_prepare($link, "SELECT `numberin` FROM `productquantit` WHERE `idprod` = ? and `cataid` = ?");
    mysqli_stmt_bind_param($stmt, "ii", $idp, $idc);
    mysqli_stmt_execute($stmt);
    $resultTName = mysqli_stmt_get_result($stmt);
    $rowName = mysqli_fetch_assoc($resultTName);
    $name = $rowName ? $rowName['numberin'] : null;
    if (empty($name))
        return (0);
    return ($name);
}
//-1 -> the Qantity you want to take is more than what we have in the store
//-2 -> the Qantity at first , that you are trying to get is empty
function updatequantityfromids($idp, $idc,$inotout,$sumamount)
{
    global $link;
    $currentquan = getqantityfromids($idp, $idc);
    if ($inotout == "+")
    {
        $updatedquan = $currentquan + $sumamount;
    }
    if ($inotout == "-")
    {
        if ($currentquan == "0")
        return ("-2");
        $updatedquan = $currentquan - $sumamount;
        if ($updatedquan < 0)
            return ("-1");
    }

    $SqlforName = "UPDATE `productquantit` SET `numberin` = '$updatedquan' where `idprod` = $idp and `cataid` = $idc ";
    mysqli_query($link, $SqlforName);

    return ($updatedquan);
}


function catafromidtoname($idc)
{
    global $link;
    $stmt = mysqli_prepare($link, "SELECT `cname` FROM `productcategory` WHERE `id` = ?");
    mysqli_stmt_bind_param($stmt, "i", $idc);
    mysqli_stmt_execute($stmt);
    $resultcategory = mysqli_stmt_get_result($stmt);
    $rowcategory = mysqli_fetch_array($resultcategory);
    $categoryvar = $rowcategory ? $rowcategory['cname'] : null;
    return ($categoryvar);
}
function catafromnametoid($cname)
{
    global $link;
    $stmt = mysqli_prepare($link, "SELECT `id` FROM `productcategory` WHERE `cname` = ?");
    mysqli_stmt_bind_param($stmt, "s", $cname);
    mysqli_stmt_execute($stmt);
    $resultcategory = mysqli_stmt_get_result($stmt);
    $rowcategory = mysqli_fetch_array($resultcategory);
    $categoryvar = $rowcategory ? $rowcategory['id'] : null;
    return ($categoryvar);
}
function namefromnametoid($pname)
{
    global $link;
    $stmt = mysqli_prepare($link, "SELECT `id` FROM `productname` WHERE `pname` = ?");
    mysqli_stmt_bind_param($stmt, "s", $pname);
    mysqli_stmt_execute($stmt);
    $resultproname = mysqli_stmt_get_result($stmt);
    $rowname = mysqli_fetch_array($resultproname);
    $pronamevar = $rowname ? $rowname['id'] : null;
    return ($pronamevar);
}

function getproductnamefromid($idp)
{
    global $link;
    $stmt = mysqli_prepare($link, "SELECT `pname` FROM `productname` WHERE `id` = ?");
    mysqli_stmt_bind_param($stmt, "i", $idp);
    mysqli_stmt_execute($stmt);
    $resulttype = mysqli_stmt_get_result($stmt);
    $rowtype = mysqli_fetch_array($resulttype);
    if (isset($rowtype['pname'])) {
        $pname = $rowtype['pname'];
        return ($pname);
    } else
        return (" ");
}

//here  main functions to get , all order related data , supply the
//order id and then you will get what ever you need ,
// customer name , date of order , discount on order and even the
//total cash in , in that order

function getcutomerfromorderid($ido)
{
    global $link;
    $stmt = mysqli_prepare($link, "SELECT `ordercutomername` FROM `orderdisanddate` WHERE `orderid` = ?");
    mysqli_stmt_bind_param($stmt, "i", $ido);
    mysqli_stmt_execute($stmt);
    $resulttype = mysqli_stmt_get_result($stmt);
    $rowtype = mysqli_fetch_array($resulttype);
    $pname = $rowtype ? $rowtype['ordercutomername'] : null;
    if (empty($pname))
        return (" ");
    return ($pname);
}
function customernamereceptrid($ido)
{
    global $link;
    $stmt = mysqli_prepare($link, "SELECT `ordercutomernamerecept` FROM `orderdisanddate` WHERE `orderid` = ?");
    mysqli_stmt_bind_param($stmt, "i", $ido);
    mysqli_stmt_execute($stmt);
    $resulttype = mysqli_stmt_get_result($stmt);
    $rowtype = mysqli_fetch_array($resulttype);
    $pname = $rowtype ? $rowtype['ordercutomernamerecept'] : null;
    if (empty($pname))
        return (" ");
    return ($pname);
}
function getdatefromorderid($ido)
{
    global $link;
    $stmt = mysqli_prepare($link, "SELECT date(`orderdate`) as orderdate FROM `orderdisanddate` WHERE `orderid` = ?");
    mysqli_stmt_bind_param($stmt, "i", $ido);
    mysqli_stmt_execute($stmt);
    $resulttype = mysqli_stmt_get_result($stmt);
    $rowtype = mysqli_fetch_array($resulttype);
    $pname = $rowtype ? $rowtype['orderdate'] : null;
    return ($pname);
}


/*				function getdatefromorderid($ido)  
// {
global $link;
$typequery = "SELECT   `timedofa`  FROM `orderdisanddate` WHERE `orderid` = $ido";
$resulttype = mysqli_query($link, $typequery);
$rowtype = mysqli_fetch_array($resulttype);
//to set the variables
$pname = $rowtype['timedofa'];
return ($pname);
}
*/
function getdiscountfromorderid($ido)
{
    global $link;
    $stmt = mysqli_prepare($link, "SELECT `orderdiscount` FROM `orderdisanddate` WHERE `orderid` = ?");
    mysqli_stmt_bind_param($stmt, "i", $ido);
    mysqli_stmt_execute($stmt);
    $resulttype = mysqli_stmt_get_result($stmt);
    $rowtype = mysqli_fetch_array($resulttype);
    $pname = $rowtype ? $rowtype['orderdiscount'] : 0;
    return ($pname);
}


/*
from the order id , to get the total
echo "<br>";
echo gettotaloforder($orderfromform);
echo "<br>";
*/
function gettotaloforder($ido)
{
    global $link;
    $total = 0;

    $discountper = getdiscountfromorderid($ido);

    $stmt = mysqli_prepare($link, "SELECT `pricesold`, `quntity` FROM `productsells` WHERE `orderno` = ?");
    mysqli_stmt_bind_param($stmt, "i", $ido);
    mysqli_stmt_execute($stmt);
    $resultsellsfromorder = mysqli_stmt_get_result($stmt);
    while ($rowprice = mysqli_fetch_array($resultsellsfromorder)) {
        $pricesold = $rowprice['pricesold'];
        $quansold = $rowprice['quntity'];
        $priceaftermult = $pricesold * $quansold;
        $total += $priceaftermult;
    }

    $totalafterdiscount = CalaDiscount($total, $discountper);
    return ($totalafterdiscount);
}
function gettotaloforderwithoutdiscount($ido)
{
    global $link;
    $total = 0;

    $stmt = mysqli_prepare($link, "SELECT `pricesold`, `quntity` FROM `productsells` WHERE `orderno` = ?");
    mysqli_stmt_bind_param($stmt, "i", $ido);
    mysqli_stmt_execute($stmt);
    $resultsellsfromorder = mysqli_stmt_get_result($stmt);
    while ($rowprice = mysqli_fetch_array($resultsellsfromorder)) {
        $pricesold = $rowprice['pricesold'];
        $quansold = $rowprice['quntity'];
        $priceaftermult = $pricesold * $quansold;
        $total += $priceaftermult;
    }

    return ($total);
}

function getboughtprice($soldprice, $idp, $idc)
{
    global $link;
    $stmt = mysqli_prepare($link, "SELECT `pricein` FROM `productprice` WHERE `pricetobesold` = ? and `cataid` = ? and `idprod` = ?");
    mysqli_stmt_bind_param($stmt, "sii", $soldprice, $idc, $idp);
    mysqli_stmt_execute($stmt);
    $resultsellsfromorder = mysqli_stmt_get_result($stmt);
    $rowprice = mysqli_fetch_array($resultsellsfromorder);
    if (isset($rowprice['pricein']))
        $pricebought = $rowprice['pricein'];
    else
        $pricebought = 0;
    return ($pricebought);
}

/*

test drive
echo "<td>".$pricesold."->".changepricewithper($productid, $cataid, $typeid,50)."</td>";
*/
function changepricewithper($idp, $idc, $value)
{
    global $link;
    global $suser_name;
    $Sqlforpricevalue = "SELECT `id`, `idprod`, `pricein`, `pricetobesold`, `active`, `cataid` FROM `productprice` WHERE `active` = 1 and `idprod` = $idp and `cataid` = $idc ";

    $resultTVal = mysqli_query($link, $Sqlforpricevalue);
    $rowval = mysqli_fetch_assoc($resultTVal);
    $idfrompricetype = $rowval['id'];


    $pricebought = $rowval['pricein'];
    $newaddedpartin = ($pricebought * $value) / 100;
    $newaddedin = $newaddedpartin + $pricebought;


    $oldvalue = $rowval['pricetobesold'];
    $newaddedpart = ($oldvalue * $value) / 100;
    $newadded = $newaddedpart + $oldvalue;

    $Sqlupdateactivezero = "UPDATE `productprice` SET `active` = '0' WHERE `id`  = '$idfrompricetype'";
    mysqli_query($link, $Sqlupdateactivezero);

    //ShowinaLine($SqlforName);
    $Sqlforaddingnew = "INSERT INTO `productprice`( `idprod`, `pricein`, `pricetobesold`, `active`, `cataid`,`user_namel`,`timedofa`) VALUES ('$idp','$newaddedin','$newadded','1','$idc','$suser_name',now())";
    mysqli_query($link, $Sqlforaddingnew);
}

/*

test drive
echo "<td>".$pricesold."->".changepricewithperless($productid, $cataid, $typeid,50)."</td>";
*/
function changepricewithperless($idp, $idc, $value)
{
    global $link;
    global $suser_name;
    $Sqlforpricevalue = "SELECT `id`, `idprod`, `pricein`, `pricetobesold`, `active`, `cataid` FROM `productprice` WHERE `active` = 1 and `idprod` = $idp and `cataid` = $idc ";

    $resultTVal = mysqli_query($link, $Sqlforpricevalue);
    $rowval = mysqli_fetch_assoc($resultTVal);
    $idfrompricetype = $rowval['id'];

    $oldpricebought = $rowval['pricein'];
    $newsubedpartin = ($oldpricebought * $value) / 100;
    $newaddedpricein = $oldpricebought - $newsubedpartin;

    $oldvalue = $rowval['pricetobesold'];
    $newsubedpart = ($oldvalue * $value) / 100;
    $newadded = $oldvalue - $newsubedpart;

    $Sqlupdateactivezero = "UPDATE `productprice` SET `active` = '0' WHERE `id`  = '$idfrompricetype'";
    mysqli_query($link, $Sqlupdateactivezero);

    //ShowinaLine($SqlforName);
    $Sqlforaddingnew = "INSERT INTO `productprice`( `idprod`, `pricein`, `pricetobesold`, `active`, `cataid`,`user_namel`,`timedofa`) VALUES ('$idp','$newaddedpricein','$newadded','1','$idc','$suser_name',now())";
    mysqli_query($link, $Sqlforaddingnew);
}



// -1 not there , 1 there !
function checkiftherename($name)
{
    global $link;
    $sql = "SELECT `id` as countname FROM `productcategory` WHERE `cname` = '$name'";
    $result = mysqli_query($link, $sql);
    $row = mysqli_fetch_array($result);
    $count = $row['countname'];
    if (empty($count))
        return ("no id");
    return ($count);
}
function checkiftherethisproduct($name)
{
    global $link;
    $sql = "SELECT `id` as countname  FROM `productname` WHERE `pname` = '$name'";
    $result = mysqli_query($link, $sql);
    $row = mysqli_fetch_array($result);
    $count = $row['countname'];
    if (empty($count))
        return ("no id");
    return ($count);
}
function checkbothifthere($idp, $idc)
{
    global $link;
    $sql = "SELECT count(*) as counthere FROM `productprice` WHERE `cataid` = '$idc' and `idprod` = '$idp' ";
    $result = mysqli_query($link, $sql);
    $row = mysqli_fetch_array($result);
    $count = $row['counthere'];
    if (empty($count))
        return (-1);
    return ($count);
}
function listofpaymenttypes($Par = NULL)
{

    ?>

            <select name="sourceofcash" id="Statetypo" class="form-control">
                <?php
                switch ($Par) {
                    case 'زبون': {
                        ?>
                            <option selected value="زبون">زبون</option>
                            <option value="رواتب">رواتب</option>
                            <option value="منصرفات">منصرفات</option>
                            <option value="profits">ارباح</option>
                            <option value="سلفية">سلفية</option>
                            <option value="externalloan">سلفيات خارجية</option>
                            <option value="خزنه">خزنه</option>
                        <?php
                    }
                        break;
                    case 'رواتب': {
                        ?>
                            <option value="زبون">زبون</option>
                            <option selected value="رواتب">رواتب</option>
                            <option value="منصرفات">منصرفات</option>
                            <option value="profits">ارباح</option>
                            <option value="سلفية">سلفية</option>
                            <option value="externalloan">سلفيات خارجية</option>
                            <option value="خزنه">خزنه</option>

                        <?php
                    }
                        break;
                    case 'منصرفات': {
                        ?>
                            <option value="زبون">زبون</option>
                            <option value="رواتب">رواتب</option>
                            <option selected value="منصرفات">منصرفات</option>
                            <option value="profits">ارباح</option>
                            <option value="سلفية">سلفية</option>
                            <option value="externalloan">سلفيات خارجية</option>
                            <option value="خزنه">خزنه</option>
                        <?php
                    }
                        break;
                    case 'سلفية': {
                        ?>
                            <option value="زبون">زبون</option>
                            <option value="رواتب">رواتب</option>
                            <option value="منصرفات">منصرفات</option>
                            <option value="profits">ارباح</option>
                            <option selected value="سلفية">سلفية</option>
                            <option value="externalloan">سلفيات خارجية</option>
                            <option value="خزنه">خزنه</option>

                        <?php
                    }
                        break;

                    case 'profits': {
                        ?>
                            <option value="زبون">زبون</option>
                            <option value="رواتب">رواتب</option>
                            <option value="منصرفات">منصرفات</option>
                            <option selected value="profits">ارباح</option>
                            <option value="سلفية">سلفية</option>
                            <option value="externalloan">سلفيات خارجية</option>
                            <option value="خزنه">خزنه</option>
                        <?php
                    }
                        break;
                    case 'externalloan': {
                        ?>
                            <option value="زبون">زبون</option>
                            <option value="رواتب">رواتب</option>
                            <option value="منصرفات">منصرفات</option>
                            <option value="profits">ارباح</option>
                            <option value="سلفية">سلفية</option>
                            <option selected value="externalloan">سلفيات خارجية</option>
                            <option value="خزنه">خزنه</option>
                        <?php
                    }
                        break;

                    case 'خزنه': {
                        ?>
                            <option value="زبون">زبون</option>
                            <option value="رواتب">رواتب</option>
                            <option value="منصرفات">منصرفات</option>
                            <option value="profits">ارباح</option>
                            <option value="سلفية">سلفية</option>
                            <option value="externalloan">سلفيات خارجية</option>
                            <option selected value="خزنه">خزنه</option>
                        <?php
                    }
                        break;
                    case 'مبيعات': {
                        ?>
                            <option selected value="مبيعات">مبيعات</option>

                        <?php
                    }

                        break;

                    default:
                        ?>
                        <option value="زبون">زبون</option>
                        <option value="رواتب">رواتب</option>
                        <option value="منصرفات">منصرفات</option>
                        <option value="profits">ارباح</option>
                        <option value="سلفية">سلفية</option>
                        <option value="externalloan">سلفيات خارجية</option>
                        <option value="خزنه">خزنه</option>
                        <?php
                        break;
                }
                ?>
            </select>

            <?php
}
function listofpaymenttypes2($Par = NULL)
{

    ?>

            <select name="sourceofcash" id="Statetypo" class="form-control">
                <?php
                switch ($Par) {
                    case 'زبون': {
                        ?>
                            <option selected value="زبون">زبون</option>
                            <option value="رواتب">رواتب</option>
                            <option value="منصرفات">منصرفات</option>
                            <option value="سلفية">سلفية</option>
                            <option value="externalloan">سلفيات خارجية</option>
                            <option value="خزنه">خزنه</option>
                        <?php
                    }
                        break;
                    case 'رواتب': {
                        ?>
                            <option value="زبون">زبون</option>
                            <option selected value="رواتب">رواتب</option>
                            <option value="منصرفات">منصرفات</option>
                            <option value="سلفية">سلفية</option>
                            <option value="externalloan">سلفيات خارجية</option>
                            <option value="خزنه">خزنه</option>

                        <?php
                    }
                        break;
                    case 'منصرفات': {
                        ?>
                            <option value="زبون">زبون</option>
                            <option value="رواتب">رواتب</option>
                            <option selected value="منصرفات">منصرفات</option>
                            <option value="سلفية">سلفية</option>
                            <option value="externalloan">سلفيات خارجية</option>
                            <option value="خزنه">خزنه</option>
                        <?php
                    }
                        break;
                    case 'سلفية': {
                        ?>
                            <option value="زبون">زبون</option>
                            <option value="رواتب">رواتب</option>
                            <option value="منصرفات">منصرفات</option>
                            <option selected value="سلفية">سلفية</option>
                            <option value="externalloan">سلفيات خارجية</option>
                            <option value="خزنه">خزنه</option>

                        <?php
                    }
                        break;

                    case 'externalloan': {
                        ?>
                            <option value="زبون">زبون</option>
                            <option value="رواتب">رواتب</option>
                            <option value="منصرفات">منصرفات</option>
                            <option value="سلفية">سلفية</option>
                            <option selected value="externalloan">سلفيات خارجية</option>
                            <option value="خزنه">خزنه</option>
                        <?php
                    }
                        break;

                    case 'خزنه': {
                        ?>
                            <option value="زبون">زبون</option>
                            <option value="رواتب">رواتب</option>
                            <option value="منصرفات">منصرفات</option>
                            <option value="سلفية">سلفية</option>
                            <option value="externalloan">سلفيات خارجية</option>
                            <option selected value="خزنه">خزنه</option>
                        <?php
                    }
                        break;
                    case 'مبيعات': {
                        ?>
                            <option selected value="مبيعات">مبيعات</option>

                        <?php
                    }

                        break;

                    default:
                        ?>
                        <option value="زبون">زبون</option>
                        <option value="رواتب">رواتب</option>
                        <option value="منصرفات">منصرفات</option>
                        <option value="سلفية">سلفية</option>
                        <option value="externalloan">سلفيات خارجية</option>
                        <option value="خزنه">خزنه</option>
                        <?php
                        break;
                }
                ?>
            </select>

            <?php
}
?>
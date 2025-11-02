<?php


function dateDifference($date_1, $date_2, $differenceFormat = '%a')
{
    $datetime1 = date_create($date_1);
    $datetime2 = date_create($date_2);
    $interval = date_diff($datetime1, $datetime2, FALSE);
    return $interval->format($differenceFormat);
}


function NameToMonth($Number)
{
    switch ($Number) {
        case 1:
            $RName = 'Jan';
            break;
        case 2:
            $RName = 'Feb';
            break;
        case 3:
            $RName = 'Mar';
            break;
        case 4:
            $RName = 'Apr';
            break;
        case 5:
            $RName = 'May';
            break;
        case 6:
            $RName = 'June';
            break;
        case 7:
            $RName = 'July';
            break;
        case 8:
            $RName = 'Aug';
            break;
        case 9:
            $RName = 'Sept';
            break;
        case 10:
            $RName = 'Oct';
            break;
        case 11:
            $RName = 'Nov';
            break;
        case 12:
            $RName = 'Dec';
            break;

    }
    return ($RName);
}

function MonthToNumber($NameM)
{

    switch ($NameM) {
        case "January":
            $RNum = 1;
            break;
        case "February":
            $RNum = 2;
            break;
        case "March":
            $RNum = 3;
            break;
        case "April":
            $RNum = 4;
            break;
        case "May":
            $RNum = 5;
            break;
        case "June":
            $RNum = 6;
            break;
        case "July":
            $RNum = 7;
            break;
        case "August":
            $RNum = 8;
            break;
        case "September":
            $RNum = 9;
            break;
        case "October":
            $RNum = 10;
            break;
        case "November":
            $RNum = 11;
            break;
        case "December":
            $RNum = 12;
            break;
			
			

    }
	if (isset($RNum))
    return ($RNum);
}



/*
all those functions are related to use the function to display code
in those lines , you use displaydate 1 or 2 or .....

-then you use ...->
  <?php DisplayDate(""); ?>

  -in - > db
$datefrom    = changedateformate(Eatdayformat($_POST['Day'],$_POST['Month'],$_POST['Year']));

-outfrom <- db
list($FromTrainSyear, $FromTrainSmonth, $FromTrainSday) = explode("-", $FromTrainS);

-to use it and its brother
if (isset($FromTrainSyear))
	DisplaySelectedDate("",$FromTrainSday,$FromTrainSmonth,$FromTrainSyear);
else
	DisplayDate("");

*note->for this code to work in any other site you need to
re check (DisplayDate) classes and displays
*/
function changedateformate($DateBefore)
{

    list($Pday, $Pmonth,$Pyear ) = explode(" ", $DateBefore);

    $Postmonth = MonthToNumber($Pmonth);
    if ($Postmonth < 10)
        $Postmonth = "0".$Postmonth;

     $DateAfter =  $Pyear."-".$Postmonth."-".$Pday;

    return($DateAfter);
}
function Eatdayformat($Day , $Month , $Year)
{
    if($Day < 10)
        $Day = "0".$Day;
    switch($Month)
    {
        case 1:
            $Month = "January";
            break;
        case 2:
            $Month = "February";
            break;
        case 3:
            $Month = "March";
            break;
        case 4:
            $Month = "April";
            break;
        case 5:
            $Month = "May";
            break;
        case 6:
            $Month = "June";
            break;
        case 7:
            $Month = "July";
            break;
        case 8:
            $Month = "August";
            break;
        case 9:
            $Month = "September";
            break;
        case 10:
            $Month = "October";
            break;
        case 11:
            $Month = "November";
            break;
        case 12:
            $Month = "December";
            break;
    }
return ($Day." ".$Month." ".$Year);
    //2018-08-08
}
function DisplayDate($NameLabel)
{
    $today = date("Y-m-d");
    list($Tyear, $Tmonth, $Tday) = explode("-", $today);

	?>
	<div class="form-group">
   <div class="col-sm-10">
   <select id="Year" name="Year" class="select2-selection__rendered">
	<option value="Year" selected>السنة</option>
<?php
for ($i = date("Y"); $i >= 1950 ; $i--)
{
    if ($Tyear == $i)
        echo "<option selected value = $i> $i</option>";
    else
        echo "<option value = $i> $i</option>";
}
       ?>
</select>
<select id="Month" name="Month" class="select2-selection__rendered">
<option value="Month" selected>الشهر</option>
<?php
for ($i = 01; $i <= 12; $i++)
{
    if ($Tmonth == $i)
        echo "<option selected value = $i> $i</option>";
    else
        echo "<option value = $i> $i</option>";
}
    ?>
</select>
<select id="Day" name="Day" class="select2-selection__rendered">
    <option value="Day" selected>اليوم</option>
    <?php
    for ($i = 01; $i <= 31; $i++)
    {
        if ($Tday == $i)
            echo "<option selected value = $i> $i</option>";
        else
            echo "<option value = $i> $i</option>";
    }
    ?>
</select>
 <span class="glyphicon glyphicon-calendar"></span>
    </div>

	 <label class="col-sm-2 control-label" for="radiobtns"><?php echo $NameLabel;?></label>
    	</div><!-- /control-group -->
    <br>
	<?php
}
function DisplayDate2nd($NameLabel)
{
    $today = date("Y-m-d");
    list($Tyear, $Tmonth, $Tday) = explode("-", $today);

	?>
	<div class="form-group">
   <div class="col-sm-10">
   <select id="Year2nd" name="Year2nd" class="select2-selection__rendered">
	<option value="Year" selected>السنة</option>
<?php
for ($i = date("Y"); $i >= 1950 ; $i--)
{
    if ($Tyear == $i)
        echo "<option selected value = $i> $i</option>";
    else
        echo "<option value = $i> $i</option>";
}

?>
</select>
<select id="Month2nd" name="Month2nd" class="select2-selection__rendered">
<option value="Month" selected>الشهر</option>
<?php
for ($i = 01; $i <= 12; $i++)
{
    if ($Tmonth == $i)
        echo "<option selected value = $i> $i</option>";
    else
        echo "<option value = $i> $i</option>";
}

    ?>
</select>
<select id="Day2nd" name="Day2nd" class="select2-selection__rendered">
    <option value="Day" selected>اليوم</option>
    <?php
    for ($i = 01; $i <= 31; $i++)
    {
        if ($Tday == $i)
            echo "<option selected value = $i> $i</option>";
        else
            echo "<option value = $i> $i</option>";
    }

    ?>
</select>
 <span class="glyphicon glyphicon-calendar"></span>
    </div>

	 <label class="col-sm-2 control-label" for="radiobtns"><?php echo $NameLabel;?></label>
    	</div><!-- /control-group -->
    <br>
	<?php
}

function DisplaySelectedDate($NameLabel,$Day ,$Month ,$Year)
{
	?>
	<div class="form-group">
   <div class="col-sm-10">
   <select id="Year" name="Year" class="select2-selection__rendered">
	<option value="Year" selected>السنة</option>
<?php
                    for ($i = date("Y"); $i >=1950 ; $i--)
                        if ($Year == $i)
                            echo "<option selected value = $i> $i</option>";
                        else
                            echo "<option value = $i> $i</option>";
                    ?>
                </select>
                <select id="Month" name="Month" class="select2-selection__rendered">
                    <option value="Month" selected>الشهر</option>
                    <?php
                    for ($i = 01; $i <= 12; $i++)
                        if ($Month == $i)
                            echo "<option selected value = $i> $i</option>";
                        else
                            echo "<option value = $i> $i</option>";
                    ?>
                </select>
                <select id="Day" name="Day" class="select2-selection__rendered">
                    <option value="Day" selected>اليوم</option>
                    <?php
                    for ($i = 01; $i <= 31; $i++)
                        if ($Day == $i)
                            echo "<option selected value = $i> $i</option>";
                        else
                            echo "<option value = $i> $i</option>";
                    ?>
</select>
 <span class="glyphicon glyphicon-calendar"></span>
    </div>

	 <label class="col-sm-2 control-label" for="radiobtns"><?php echo $NameLabel;?></label>
    	</div><!-- /control-group -->
    <br>
	<?php
}

function DisplaySelectedDate2nd($NameLabel,$Day ,$Month ,$Year)
{
	?>
	<div class="form-group">
   <div class="col-sm-10">
   <select id="Year" name="Year2nd" class="select2-selection__rendered">
	<option value="Year" selected>السنة</option>
<?php
                    for ($i = date("Y"); $i >= 1950 ; $i--)
                        if ($Year == $i)
                            echo "<option selected value = $i> $i</option>";
                        else
                            echo "<option value = $i> $i</option>";
                    ?>
                </select>
                <select id="Month2nd" name="Month2nd" class="select2-selection__rendered">
                    <option value="Month" selected>الشهر</option>
                    <?php
                    for ($i = 01; $i <= 12; $i++)
                        if ($Month == $i)
                            echo "<option selected value = $i> $i</option>";
                        else
                            echo "<option value = $i> $i</option>";
                    ?>
                </select>
                <select id="Day2nd" name="Day2nd" class="select2-selection__rendered">
                    <option value="Day" selected>اليوم</option>
                    <?php
                    for ($i = 01; $i <= 31; $i++)
                        if ($Day == $i)
                            echo "<option selected value = $i> $i</option>";
                        else
                            echo "<option value = $i> $i</option>";
                    ?>
</select>
 <span class="glyphicon glyphicon-calendar"></span>
    </div>

	 <label class="col-sm-2 control-label" for="radiobtns"><?php echo $NameLabel;?></label>
    	</div><!-- /control-group -->
    <br>
	<?php
}
?>

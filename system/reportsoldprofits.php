<?php
require_once "config.php";
require_once "funcconstatic.php";
?>

<?php

ShowHead("تقرير ارباح المنتجات");

?>
  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
      <?php supersidebar('Proreport','profit');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        صفحة التقارير
        <small>تقرير الارباح</small>
      </h1>

    </section>

     <!-- Main content -->
    <section class="content">


      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">



        </div>
        <?php
        if (isset($_POST['Empty']))
          unset($_POST['proudctnameboxselect']);
        if (isset($_POST['proudctnameboxselect']) and $_POST['proudctnameboxselect'] != "")
        {
          $nameofcata = $_POST['proudctnameboxselect'];
          $cataid = catafromnametoid($nameofcata);
          $where = "where `cataid`= $cataid ";
        }
        else
          $where = " ";
        
        // Safely get date values from POST with defaults
        $day = isset($_POST['Day']) ? $_POST['Day'] : '';
        $month = isset($_POST['Month']) ? $_POST['Month'] : '';
        $year = isset($_POST['Year']) ? $_POST['Year'] : '';
        $day2nd = isset($_POST['Day2nd']) ? $_POST['Day2nd'] : '';
        $month2nd = isset($_POST['Month2nd']) ? $_POST['Month2nd'] : '';
        $year2nd = isset($_POST['Year2nd']) ? $_POST['Year2nd'] : '';
        
        $before   = changedateformate(Eatdayformat($day, $month, $year));
        $after    = changedateformate(Eatdayformat($day2nd, $month2nd, $year2nd));
        if ($before == "Year-0-0Day" || $after == "Year-0-0Day" || $after == "-0-0" || $before == "-0-0" )
        {
          $sqlordersql = "SELECT `orderid` FROM `orderdisanddate`  ";
        }
        else 
        $sqlordersql = "SELECT `orderid` FROM `orderdisanddate` WHERE date(`orderdate`) between '$before' and '$after' ";
        echo "<br>";
       
        $resultordersql = mysqli_query($link,$sqlordersql);
        $wheretest ="orderno in (";
        $coma = 0;
        while ($rowordersql   = mysqli_fetch_array($resultordersql))
        {
          if ($coma != 0)
          {
            $wheretest = $wheretest." , ";
          }
          $ordersetin = $rowordersql['orderid'];
          $wheretest = $wheretest."$ordersetin";
          $coma++;
        }
        $wheretest = $wheretest.") ";

        //$beforeorderno;
        //$afterorderno;
        
        if ($before == "Year-0-0Day" || $after == "Year-0-0Day" || $after == "-0-0" || $before == "-0-0" )
        {
          echo "";
        }
        else {
          if ($where == " ")
            $where = "where $wheretest ";
          else
          {
            $where = $where." and $wheretest";
          }
        }
        ?>
        <form method = 'POST' action = "reportsoldprofits.php">
          <div class="form-group">
            <div class="col-sm-10">
              <input name="proudctnameboxselect" type="text" value = "<?php if (isset($_POST['proudctnameboxselect']))
{
  echo htmlspecialchars($_POST['proudctnameboxselect'], ENT_QUOTES, 'UTF-8');
} ?>" list="cars2" class="form-control"/>
              <?php
              list($beofreyear, $beofremonth, $beofreday) = explode("-", $before);
              if (isset($beofreyear))
                DisplaySelectedDate("من",$beofreday,$beofremonth,$beofreyear);
              else
                DisplayDate("من");
              list($afteryear, $aftermonth, $afterday) = explode("-", $after);
              if (isset($afteryear))
                DisplaySelectedDate2nd("الي",$afterday,$aftermonth,$afteryear);
              else
                DisplayDate2nd("الي");?>
              <button type="submit" class="btn btn-default">+</button>
              <button type="submit" name = "Empty" class="btn btn-default">عرض الكل</button>
              <?php listofcatanamebox(); ?>
            </div>
            <label for="inputPassword3" class="col-sm-2 control-label">صف المنتج</label>
          </div>
        </form>
        <div class="box-body">
          <div id="printableArea" class="box-body" style="font-family:'Droid Arabic Naskh', serif;">
            <div class="box-body">
				 <!-- /.box-header -->
              <div class="box-body">
                <table id="example2" class="table table-bordered table-hover">
                  <center>
                <font size="7"  color="black"><?php global $SYSTEM_NAME; echo htmlspecialchars($SYSTEM_NAME, ENT_QUOTES, 'UTF-8'); ?></font>
                 </center>
                  <thead>
                    <tr>
                      <th>الرقم</th>
                      <th>اسم المنتج</th>
                      <th>صنف المنتج</th>
                      <th>كمية المنتج</th>
                      <th>ارباح الوحده</th>
                      <th>مجموعة الارباح</th>
                      <th>التاريخ</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                  $sqltoshowreport = "SELECT `id`, `idprod`, `cataid`, `pricesold`, `quntity`, `orderno` FROM `productsells` $where ";
                  $resultfromssqlreport = mysqli_query($link,$sqltoshowreport);
                  $countx   = 1;
                  $total = 0;
                  $total23 = 0;
                  $total12 = 0;
                  while ($rowfromsqlreport   = mysqli_fetch_array($resultfromssqlreport))
                  {
                    
                    $idp       = $rowfromsqlreport['idprod'];
                    $pname     = getproductnamefromid($idp);
                    $cataid    = $rowfromsqlreport['cataid'];
                    $cataname  = catafromidtoname($cataid);
                    $pricesold = $rowfromsqlreport['pricesold'];
                    $quntity   = $rowfromsqlreport['quntity'];
                    $orderno   = $rowfromsqlreport['orderno'];
                    $oldboughtprice = getboughtprice($pricesold,$idp,$cataid);
                    $prfitorlost = $pricesold-$oldboughtprice;
                    echo "<tr>";
                    echo "<td>".$countx."</td>";
                    $countx++;
                    echo "<td>".$pname."</td>";
                    echo "<td>".$cataname."</td>";
                    echo "<td>".$quntity."</td>";
                    echo "<td>".$prfitorlost."</td>";
                    echo "<td>".number_format($prfitorlost*$quntity,0)."</td>";
                    echo "<td>".getdatefromorderid($orderno)."</td>";
                  $total+=$prfitorlost*$quntity;
                  }
                   $sqltogettheereportin = "SELECT `id`, `accountname`, `accountroot`, `method`, `accountdesc`, `accountamount`,  `inorout`, date(accountdate) as accountdate, `user_namel`, `timedofa` FROM `accountp` where  `accountroot` = 'profits'  order by accountname";
                  $resultfromssqlreportin = mysqli_query($link,$sqltogettheereportin);
                  while ($rowproduct   = mysqli_fetch_array($resultfromssqlreportin))
                    {
                      $idvar            = $rowproduct['id'];
                      $accountnamevar   = $rowproduct['accountname'];
                      $accountrootvar   = $rowproduct['accountroot'];
                      $methodvar        = $rowproduct['method'];
                      $accountdescvar   = $rowproduct['accountdesc'];
                      $accountamountvar = $rowproduct['accountamount'];
                      $inoroutvar       = $rowproduct['inorout'];
                      $accountdatevar   = $rowproduct['accountdate'];
                      list($accountdatevaryear, $accountdatevarmonth, $accountdatevarday) = explode("-", $accountdatevar);


                    echo "<tr>";
                    echo "<td>".$countx."</td>";
                    $countx++;
                    echo "<td>".$accountnamevar."</td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    if ($inoroutvar == '23')
                    {
                      $total23 += $accountamountvar;
                      echo "<td> - </td>";
                    }
					
                    if ($inoroutvar == '12' or $inoroutvar == '93' )
                    {
                      $total12 += $accountamountvar;
                        echo "<td> + </td>";
                    }

                    echo "<td>".number_format($accountamountvar,0)."</td>";
                    echo "<td>".$accountdatevar."</td>";
}
                    ?>
              <tr>
              <td>اجمالي</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
						<td><strong><?php echo number_format($total,0);?></strong></td>

               </tr>
               <tr><td>الاجمالي بعد</td>
                 <td></td>
                 <td></td>
                 <td></td>
                 <td></td>
                 <?php $totalafterde = $total + $total12 - $total23; ?>
                 <td><strong><?php echo number_format($totalafterde,0);?></strong></td>

               </tr>
               </tbody>

              </table>
			  		 <div class="box-footer">

              </div>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->

              </div>
              <!-- /.box-body -->

              <!-- /.box-footer -->

        </div>
        <!-- /.box-body -->

        <!-- /.box-footer-->
      </div>
      <!-- /.box -->
<button type="submit" onclick="printDiv('printableArea')" class="btn btn-default">طباعة</button>

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <?php
  ShowFoot();
  ?>

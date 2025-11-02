<?php
require_once "config.php";
require_once "funcconstatic.php";
?>
<?php

ShowHead("تقرير الدفع بالاجل الشهري");

?>
  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
      <?php supersidebar('monthreport','prouductpaymentdelaymonth');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        صفحة التقارير الشهرية
       <small>تقرير ديون العملاء بالاجل الشهري</small>
      </h1>

    </section>

     <!-- Main content -->
    <section class="content">


      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
        </div>
       <div class="box-body">
          <form class="form-horizontal" action = "reportmonthprouductpaymentdelay.php" method = "POST">
            <?php
              $before   = date('Y-m-01');
              $after    = date('Y-m-t');
            $where = "where date(accountdate) between '$before' and '$after'";
            if (isset($_POST['customerdelayname']))
            {
              $CusName = $_POST['customerdelayname'];
              listofusersdelayenhanced($CusName);
              if ($CusName == "nothing")
                $where = $where." ";
              else
                $where = $where." and `accountname` = '$CusName'";
            }
            else
            {
              listofusersdelayenhanced();
              $where = $where."";
            }
            ?>
             <button name = "killtempbut" type="submit" class="btn btn-default">بحث</button>
            </form>
		   <div id="printableArea" class="box-body" style="font-family:'Droid Arabic Naskh', serif;">
              <div class="box-body">
				 <!-- /.box-header -->
			<div class="box-body">
              <table id="example2" class="table table-bordered table-hover">

				  <center>
                <font size="8"  color="black"><?php global $SYSTEM_NAME; echo htmlspecialchars($SYSTEM_NAME, ENT_QUOTES, 'UTF-8'); ?></font>
                 </center>
                <thead>
                <th >الرقم</th>
                <th>اسم العميل</th>
                <th >بيانات الطلب	</th>
                  <th>رقم الطلب</th>
                <th>المقدار</th>
                <th>حركة المال</th>
                <th>التاريخ</th>
                </thead>
                <tbody>

                  <?php

				//where `active` = '1'
                 $sqltoshow = "SELECT `id`, `accountname`,  `accountnamerecept`, `accountamount`, `inorout`, date(accountdate) as accountdate, `orderno`, `typepayment`, `active`, `user_namel`, `timedofa` FROM `customerdelaypayment` $where order by `accountdate`";
                  $resultproudact = mysqli_query($link, $sqltoshow);
                  $countx = 1;

                  $totalofwanted = 0;
                  $totalofpayed  = 0;
                  $totalofreming = 0;

                  $total23 = 0;
                  $total12  = 0;
                  while ($rowproduct   = mysqli_fetch_array($resultproudact))
                  {
                    $fistlist = 0;
                    $orderno = $rowproduct['orderno'];
                    $customername = $rowproduct['accountname'];
					$accountnamerecept = $rowproduct['accountnamerecept'];
                    //what's been payed
                    $totalofremeing    = gettotalreadwantedordercheckDpayment($customername);
                    //total of cash wanted
                    $reming            = gettotalwantedordercheckDpayment($customername);
                    $wantedcashfromhim = $reming - $totalofremeing;
                    //what's been payed
                    $totalofpayed +=$totalofremeing;
                    //total of cash wanted
                    $totalofwanted +=$reming;
                    // one - the other one to get whats left
                    $wantedcashfromhim = $reming - $totalofremeing;
                    $totalofreming   += $wantedcashfromhim;
                    $idvar            = $rowproduct['id'];
                    $accountnamevar   = $rowproduct['accountname'];
					$accountnamereceptvar   = $rowproduct['accountnamerecept'];
                    $methodvar        = $rowproduct['typepayment'];
                   
                    $accountamountvar = $rowproduct['accountamount'];
                    $inoroutvar       = $rowproduct['inorout'];
                    $accountdatevar   = $rowproduct['accountdate'];
                    list($accountdatevaryear, $accountdatevarmonth, $accountdatevarday) = explode("-", $accountdatevar);


                    if ($inoroutvar == '23')
                      $total23 += $accountamountvar;
                    if ($inoroutvar == '12')
                      $total12  += $accountamountvar;

                  ?>
                  <tr>
                    <input name = "idvar" type = "hidden" value = "<?php echo $idvar;?>">
                    <td width="1%"><?php echo $countx;?>.</td>
                    <td ><?php echo $accountnamevar;?></td>
										<td><?php
                    if ($inoroutvar == '23')
                    {

                      $sqlsellsfromorder = "SELECT `idprod`, `cataid`, `pricesold`, `quntity`, `orderno` FROM `productsells` WHERE `orderno` = $orderno";
                      $resultsellsfromorder = mysqli_query($link, $sqlsellsfromorder);
                      while ($rowprice = mysqli_fetch_array($resultsellsfromorder))
                      {
                        if ($fistlist == 0)
                        {
                          $fistlist++;
                          echo "<table class = 'table table-bordered table-hover'>";
                          echo "<th>"."الاسم"."</th>";
						    echo "<th>"."اسم المستلم"."</th>";
                          echo "<th>"."الكمية"."</th>";
                          echo "<th>"."سعر"."</th>";
                           echo "<th>"."الاجمالي"."</th>";
                        }
                        $productid = $rowprice['idprod'];
                        $cataid = $rowprice['cataid'];

                        $pnamein    = productidtoname($productid);
                        $catanamein = catafromidtoname($cataid);
                        $quansold = $rowprice['quntity'];
                        $pricesold = $rowprice['pricesold'];
                        $priceaftermult = $pricesold * $quansold;
                        echo "<tr>";
                        echo "<td>".$pnamein." ".$catanamein."</td>";
						echo "<td>".$accountnamereceptvar."</td>";

                        echo "<td>$quansold</td>";

                        echo "<td>".number_format($pricesold,0)."</td>";

                        echo "<td>".number_format($priceaftermult,0)."</td>";
                        echo "</tr>";
                      }
                      echo "</table>";
                    }
                      ?></td>
                      <?php
                      echo "<td>";
                      ?>
                      <a href = "productorderreturn.php?ordernofromdb= <?php echo $orderno; ?>"><?php echo arabic_w2e($orderno); ?></a>
                      <?php
                      echo "</td>";

                      ?>

												<td><?php echo number_format($accountamountvar,0);?></td>

													<td><?php echo naminginorout($inoroutvar);?></td>
													<td><?php echo $accountdatevar;?></td>

							<?php
							$countx += 1;
							}
                         ?>

               </tbody>

              </table>
         <table id="example2" class="table table-bordered table-hover">
          <tr>
              <td colspan = '2'>اجمالي المطلوب</td>

							<td><?php echo number_format($total23,0);?></td>
               <td>اجمالي المسدد</td>
							<td><?php echo number_format($total12,0);?></td>
							<td>المتبقي</td>

              <td><?php echo number_format($total23 - $total12,0);?></td>

                  </tr>
           </table>
			 <div class="box-footer">


              </div>
            </div>

          </div>

              </div>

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

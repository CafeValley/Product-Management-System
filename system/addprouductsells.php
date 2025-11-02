<?php
require_once "config.php";
require_once "funcconstatic.php";
require_once "checkiffromup.php";
$currentpage = "addprouductsells.php";
ShowHead("مبيعات");


if (isset($_GET['producttempno'])) {

  $_POST['InaddBut'] = "value";
  $idtodele = $_GET['producttempno'];

  $resutlfromtemptoper = mysqli_query($link, "SELECT `idprod`, `cataid`, `pricesold`, `datesold`, `quntity`, `customername` ,`customernamerecept` FROM `productsellstemp` WHERE `id` = '$idtodele' ");
  while ($rowfromtemptoper   = mysqli_fetch_array($resutlfromtemptoper)) {
    $productid    = $rowfromtemptoper['idprod'];
    $cataid       = $rowfromtemptoper['cataid'];
    $quantity     = $rowfromtemptoper['quntity'];
    updatequantityfromids($productid, $cataid, "+", $quantity);
  }

  mysqli_query($link, "DELETE FROM `productsellstemp` WHERE `id` = '$idtodele'  ");
}
?>

<!-- =============================================== -->

<!-- Left side column. contains the sidebar -->
<!-- here is the  -->
<?php supersidebar('prosells', 'Add'); ?>

<!-- =============================================== -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <?php
  rightsidebarnaming(" صفحه مبيعات", "بيع");
  ?>
  <!-- Main content -->
  <section class="content">


    <!-- Default box -->
    <div class="box">
      <div class="box-header with-border">


      </div>
      <div class="box-body">
        <form class="form-horizontal" action="addprouductsells.php" method="POST">
          <div class="box-body">

            <?php
            if (isset($_POST['relocatebut'])) {
              $w        = 0;

              $orderno  = getlastorder();

              $discount = $_POST['discountsold'];

              $resutlfromtemptoper = mysqli_query($link, "SELECT `idprod`, `cataid`, `pricesold`, `datesold`, `quntity`, `customername`,`customernamerecept` FROM `productsellstemp` where `whodidthis` = '$suser_name' ");
              while ($rowfromtemptoper   = mysqli_fetch_array($resutlfromtemptoper)) {
                $productid    = $rowfromtemptoper['idprod'];
                $cataid       = $rowfromtemptoper['cataid'];
                $pricesold    = $rowfromtemptoper['pricesold'];
                $quantity     = $rowfromtemptoper['quntity'];

                if ($w == 0) {
                  $customername  = $rowfromtemptoper['customername'];
                  $customernamerecept  = $rowfromtemptoper['customernamerecept'];
                  $datesold      = $rowfromtemptoper['datesold'];
                  $sqltoaddorder = "INSERT INTO `orderdisanddate`(`orderid`, `orderdate`, `orderdiscount` , `ordercutomername`, `ordercutomernamerecept`  ,`user_namel`,`timedofa`) VALUES ('$orderno','$datesold','$discount','$customername','$customernamerecept','$suser_name',now())";
                  $w++;
                }

                $Sqlfromtemptoper = "INSERT INTO `productsells`(`idprod`, `cataid`, `pricesold`, `quntity`, `orderno`,`whodidthis`)
						VALUES ('$productid','$cataid','$pricesold','$quantity','$orderno','$suser_name')";
                mysqli_query($link, $Sqlfromtemptoper);
              }

              if ($_POST['nowordelay'] == 'now') {
                mysqli_query($link, $sqltoaddorder);
                $customername = getcutomerfromorderid($orderno);
                $customernamerecept = customernamereceptrid($orderno);
                $dateoforder  = getdatefromorderid($orderno);
                $totaloforder = gettotaloforder($orderno);

                echo "تم بيع المنتجات";
                $Sqltoaddtopayment = "INSERT INTO `accountp`( `orderno`,`accountname`,`accountnamerecept`, `accountroot`, `method`, `accountdesc`, `accountamount`, `inorout`, `accountdate`, `user_namel`, `timedofa`) VALUES ('$orderno','$customername','$customernamerecept','مبيعات','كاش',' ',$totaloforder,'12','$dateoforder','$suser_name',now()) ";
                mysqli_query($link, $Sqltoaddtopayment);
              }
              if ($_POST['nowordelay'] == 'later') {

                if ($customername == '') {
                  redirectcheckcustomername('', $currentpage);
                }
                mysqli_query($link, $sqltoaddorder);
                $customername = getcutomerfromorderid($orderno);
                $customernamerecept = customernamereceptrid($orderno);
                $dateoforder  = getdatefromorderid($orderno);
                $totaloforder = gettotaloforder($orderno);
                $Sqltoaddtopaymentdelay = "INSERT INTO `customerdelaypayment`(`typepayment`,`accountname`,`accountnamerecept`, `accountamount`, `inorout`, `accountdate`,`active`,`orderno`, `user_namel`, `timedofa`) VALUES ('مبيعات','$customername','$customernamerecept','$totaloforder','23','$dateoforder','1','$orderno','$suser_name',now())";
                //23
                mysqli_query($link, $Sqltoaddtopaymentdelay);
              }
              $querydeleteallfromtemp = "DELETE FROM `productsellstemp` where `whodidthis` = '$suser_name' ";
              mysqli_query($link, $querydeleteallfromtemp);
              //select in side the  while in set
              orderadding();
              header('Location:productorder.php?ordernofromdb=' . $orderno);
              die();
            }
            if (isset($_POST['killtempbut'])) {
              $resutlfromtemptoper = mysqli_query($link, "SELECT `idprod`, `cataid`, `pricesold`, `datesold`, `quntity`, `customername`,`customernamerecept` FROM `productsellstemp` where `whodidthis` = '$suser_name' ");

              while ($rowfromtemptoper   = mysqli_fetch_array($resutlfromtemptoper)) {
                $productid    = $rowfromtemptoper['idprod'];
                $cataid       = $rowfromtemptoper['cataid'];
                $quantity     = $rowfromtemptoper['quntity'];
                updatequantityfromids($productid, $cataid, "+", $quantity);
              }
              //needed message here ! , all date where deleted ,
              $querydeleteallfromtemp = "DELETE FROM `productsellstemp` where `whodidthis` = '$suser_name' ";
              mysqli_query($link, $querydeleteallfromtemp);

              //need to rekill all data if this page is first time visited
            }

            if (isset($_GET['RID'])) {
              messagedisplaying('تم ادخال المنتج , الرجاء تاكيد الشراء', 2);
            }
            if (isset($_GET['error']))
              seterror($_GET['error']);
            ?>

            <?php
            the3selectsbox();
            ?>


            <div class="form-group">
              <div class="col-sm-10">
                <input type="text" required name="productqanti" class="form-control" id="inputEmail3" placeholder="كمية المنتج">
              </div>
              <label for="inputEmail3" class="col-sm-2 control-label">كمية المنتج</label>
            </div>

            <?php
            if (!isset($_POST['InaddBut'])) {
            ?>
              <div class="form-group">
                <div class="col-sm-10">
                  <input type="text" name="customername" class="form-control" id="customername" placeholder="اختياري">
                </div>
                <label for="inputEmail3" class="col-sm-2 control-label"> اسم العميل</label>
              </div>

              <div class="form-group">
                <div class="col-sm-10">
                  <input type="text" name="customernamerecept" class="form-control" id="customernamerecept" placeholder="اختياري">
                </div>
                <label for="inputEmail3" class="col-sm-2 control-label"> اسم المستلم</label>
              </div>

            <?php
              DisplayDate("التاريخ");
            }
            ?>

          </div>
          <div class="box-footer">
            <button type="reset" class="btn btn-default">تفريغ البيانات</button>
            <button name="InaddBut" type="submit" class="btn btn-info pull-right">اضافة</button>
          </div>


          <!-- /.box-footer -->
        </form>


        <div class="box-body">

          <div class="box">
            <?php
            ?>
            <!-- /.box-header -->

            <?php
            if (isset($_POST['InaddBut'])) {
            ?>
              <div class="box-body">
                <table id="example2" class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>الرقم</th>
                      <th>اسم المنتج</th>
                      <th>سعر البيع</th>
                      <th>صنف المنتج</th>
                      <th>اسم العميل</th>
                      <th>اسم المستلم</th>
                      <th>كمية المنتج</th>
                      <th>اجمالي</th>
                      <th>التاريخ</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>


                    <?php





                    if (!isset($_GET['producttempno'])) {

                      $productname_name = $_POST['proudctnameboxselect'];
                      $cataname_name = $_POST['proudctnameboxselect2'];
                      //checkiftherename
                      //
                      //when using the the3select (<- not the box one)
                      //$productid    = $_POST['pnameid'];
                      //$cataid       = $_POST['cataid'];

                      //when using the the3selectbox
                      $productid    = checkiftherethisproduct($productname_name);
                      $cataid       = checkiftherename($cataname_name);


                      $productquant = $_POST['productqanti'];
                      if (isset($_POST['discountsold']))
                        $discountset  = $_POST['discountsold'];
                      $customername = $_POST['customername'];
                      $customernamerecept = $_POST['customernamerecept'];

                      if (isset($_POST['Day']))
                        $datesoldat    = changedateformate(Eatdayformat($_POST['Day'], $_POST['Month'], $_POST['Year']));
                      else
                        //$datesoldat="2019-03-06";
                        $datesoldat = date("Y-m-d");

                      //comes from the above data
                      $proudctsoldprice = getprincefromproductid($productid, $cataid);

                      //needed func
                      //CalaDiscount

                      //getqantityfromids($productid,$cataid,$typeid)


                      //updatequantityfromids
                      //here to INSERT INTO `productsells

                      //-1 -> the Qantity you want to take is more than what we have in the store
                      //-2 -> the Qantity at first , that you are trying to get is empty
                      $returnfromquandata = intval(updatequantityfromids($productid, $cataid, "-", $productquant));
                      if ($returnfromquandata == "-2")
                        messagedisplaying("لا توجد كمية  كافية بالمخزن", 2);
                      if ($returnfromquandata == "-1") {
                        $whatsin = getqantityfromids($productid, $cataid);
                        messagedisplaying(" $whatsin , هذه هي الكمية الموجود فقط  الرجاء التاكد من الطلب", 2);
                      }
                      if ($returnfromquandata >= 0) {
                        $SqlforInser = "INSERT INTO `productsellstemp`(`idprod`, `cataid`, `pricesold`, `datesold`, `quntity`, `customername` ,`customernamerecept`, `whodidthis`)
					VALUES ('$productid','$cataid','$proudctsoldprice','$datesoldat','$productquant','$customername','$customernamerecept'  ,'$suser_name')";
                        mysqli_query($link, $SqlforInser);
                      }
                    }

                    $resultproudact = mysqli_query($link, "SELECT `id`, `idprod`, `cataid`, `pricesold`, `datesold`, `quntity`, `customername` ,`customernamerecept` FROM `productsellstemp` where `whodidthis` = '$suser_name' order by `id` ");
                    $countx = 1;
                    while ($rowproudact   = mysqli_fetch_array($resultproudact)) {
                      $idproducttemp = $rowproudact['id'];
                      $proudactid = $rowproudact['idprod'];
                      $cataid     = $rowproudact['cataid'];
                      $quntityvalue = $rowproudact['quntity'];

                      $dateofsold = $rowproudact['datesold'];

                      list($dateofsoldyear, $dateofsoldmonth, $dateofsoldday) = explode("-", $dateofsold);


                      $customername = $rowproudact['customername'];
                      $customernamerecept = $rowproudact['customernamerecept'];

                      //here to get the price  from the other talbes
                      //using the id

                      $categoryvar      = catafromidtoname($cataid);
                      $proudactName     = getproductnamefromid($proudactid);
                      $pricetobesoldvar = getprincefromproductid($proudactid, $cataid);

                    ?>
                      <tr>
                        <form action="addprouductsells.php" method="POST">
                          <input name="proudactid" type="hidden" value="<?php echo $proudactid; ?>">
                          <input type="hidden" name="producttempno" value="<?php echo $idproducttemp; ?>">
                          <td><?php echo $countx; ?>.</td>
                          <td><?php echo $proudactName; ?></td>
                          <td><?php echo $pricetobesoldvar; ?></td>
                          <td><?php echo $categoryvar; ?></td>
                          <td><?php echo $customername; ?></td>
                          <td><?php echo $customernamerecept; ?></td>
                          <td><?php echo $quntityvalue; ?></td>
                          <td><?php echo $quntityvalue * $pricetobesoldvar; ?></td>
                          <?php if ($countx == 1) { ?>
                            <td><?php if (isset($dateofsoldyear))
                                  DisplaySelectedDate("", $dateofsoldday, $dateofsoldmonth, $dateofsoldyear);
                                else
                                  DisplayDate(""); ?></td>

                          <?php } else {

                          ?><td>
                              <a href="addprouductsells.php?producttempno= <?php echo $idproducttemp; ?>"> -</a>
                            </td>
                        <?php

                          }
                          $countx += 1;
                        }
                        ?>

                  </tbody>
                  </tfoot>
                </table>
                <div class="form-group">
                  <div class="col-sm-10">
                    <select name="discountsold" id="discountsold" class="form-control">
                      <?php
                      for ($i = 0; $i <= 20; $i++)
                        echo "<option value='$i'>$i%</option>";
                      ?>
                    </select>

                  </div>
                  <label for="inputEmail3" class="col-sm-2 control-label">تخفيض</label>
                </div>
                <div class="form-group">
                  <div class="col-sm-10">
                    <select name="nowordelay" id="nowordelay" class="form-control">
                      <option value='now'>كاش</option>
                      <option value='later'>آجل</option>
                    </select>

                  </div>
                  <label for="inputEmail3" class="col-sm-2 control-label">الدفع</label>
                </div>
                <div class="box-footer">

                  <button name="killtempbut" type="submit" class="btn btn-default">الغاء الطلب الحالي</button>
                  <button name="relocatebut" type="submit" class="btn btn-info pull-right">تاكيد الشراء</button>
                </div>
                </form>
              <?php } ?>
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

  </section>
  <!-- /.content -->

  <!-- /.content-wrapper -->

  <?php
  ShowFoot();
  ?>
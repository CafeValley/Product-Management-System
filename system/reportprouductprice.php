<?php
require_once "config.php";
require_once "funcconstatic.php";
?>

<?php

ShowHead("تقرير المنتجات مع الاسعار");

?>
<!-- =============================================== -->

<!-- Left side column. contains the sidebar -->
<!-- here is the  -->
<?php supersidebar('Proreport', 'prices'); ?>

<!-- =============================================== -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      صفحة التقارير
      <small>تقرير الاسعار</small>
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
      if (isset($_POST['proudctnameboxselect'])) {
        $nameofcata = $_POST['proudctnameboxselect'];
        $cataid = catafromnametoid($nameofcata);
        $where = "where `cataid`= $cataid ";
      } else

        $where = "";

      ?>
      <form method='POST' action="reportprouductprice.php">
        <div class="form-group">


          <div class="col-sm-10">

            <input name="proudctnameboxselect" type="text" value="<?php if (isset($_POST['proudctnameboxselect'])) {
                                                                    echo htmlspecialchars($_POST['proudctnameboxselect'], ENT_QUOTES, 'UTF-8');
                                                                  } ?>" list="cars2" class="form-control" />
            <button type="submit" class="btn btn-default">+</button>
            <button type="submit" name="Empty" class="btn btn-default">عرض الكل</button>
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

                <thead>
                  <tr>
                    <th>الرقم</th>
                    <th>اسم المنتج</th>
                    <th>سعر الشراء</th>
                    <th>سعر البيع</th>
                    <th>كمية المنتج</th>
                    <th>صنف المنتج</th>
                    <th>مجموع سعر الشراء</th>
                    <th>مجموع سعر البيع</th>


                  </tr>
                </thead>
                <tbody>




                  <?php


                  $resultproudact = mysqli_query($link, "SELECT `id`, CONCAT(UCASE(LEFT(`pname`, 1)), SUBSTRING(`pname`, 2)) as pname
                                                    FROM `productname` order by `pname` ");


                  $countx   = 1;
                  $Total    = 0;
                  $Totalvar = 0;
                  while ($rowproudact   = mysqli_fetch_array($resultproudact)) {


                    $proudactid = $rowproudact['id'];

                    //here to get the quanitity from the other talbes
                    //using the id 
                    $quantityquery = "SELECT `id`, `idprod`, `numberin`, `cataid`, `timedofa` FROM `productquantit` WHERE `idprod` = '$proudactid' ";
                    $resultquantity = mysqli_query($link, $quantityquery);
                    $rowquantity   = mysqli_fetch_array($resultquantity);
                    //to set the variables

                    // Check if rowquantity exists before accessing array keys
                    $timedofavar    = ($rowquantity && isset($rowquantity['timedofa'])) ? $rowquantity['timedofa'] : null;
                    $cataidvar       = ($rowquantity && isset($rowquantity['cataid'])) ? $rowquantity['cataid'] : null;
                    $numbervar       = ($rowquantity && isset($rowquantity['numberin'])) ? $rowquantity['numberin'] : 0;



                    //here to get the price and the quanit from the other talbes
                    //using the id 
                    $pricequery = "SELECT `id`, `idprod`, `pricein`, `pricetobesold`, `active`, `cataid` FROM `productprice` WHERE `idprod` = $proudactid and `active` = 1";
                    $resultprice = mysqli_query($link, $pricequery);
                    $rowprice   = mysqli_fetch_array($resultprice);
                    //to set the variables
                    // Check if rowprice exists before accessing array keys
                    $pricesoldvar = ($rowprice && isset($rowprice['pricetobesold'])) ? $rowprice['pricetobesold'] : 0;
                    $priceinvar   = ($rowprice && isset($rowprice['pricein'])) ? $rowprice['pricein'] : 0;
                    $cataid       = ($rowprice && isset($rowprice['cataid'])) ? $rowprice['cataid'] : null;

                    $categoryvar = ($cataid !== null) ? catafromidtoname($cataid) : '';
                    //to set the variables



                    $proudactName = $rowproudact['pname'];

                    if (isset($_POST['proudctnameboxselect'])) {
                      if ($nameofcata == $categoryvar) {
                        $Total        = $Total + ($numbervar * $priceinvar);
                        $Totalvar     = $Totalvar + ($numbervar * $pricesoldvar);
                  ?><tr>
                          <td><?php echo $countx;
                              $countx += 1;
                              ?>.</td>
                          <td><?php echo $proudactName; ?></td>
                          <td><?php echo $priceinvar; ?></td>
                          <td><?php echo $pricesoldvar; ?></td>
                          <td><?php echo $numbervar; ?></td>
                          <td><?php echo $categoryvar; ?></td>
                          <td><?php echo ($numbervar * $priceinvar); ?></td>
                          <td><?php echo ($numbervar * $pricesoldvar); ?></td>
                        </tr>
                      <?php
                      }
                    } else {
                      $Total        = $Total + ($numbervar * $priceinvar);
                      $Totalvar     = $Totalvar + ($numbervar * $pricesoldvar);
                      ?>
                      <tr>
                        <td><?php echo $countx;
                            $countx += 1;
                            ?>.</td>
                        <td><?php echo $proudactName; ?></td>
                        <td><?php echo $priceinvar; ?></td>
                        <td><?php echo $pricesoldvar; ?></td>
                        <td><?php echo $numbervar; ?></td>
                        <td><?php echo $categoryvar; ?></td>
                        <td><?php echo number_format(($numbervar * $priceinvar), 0); ?></td>
                        <td><?php echo number_format(($numbervar * $pricesoldvar), 0); ?></td>
                      </tr>

                    <?php
                    }

                    ?>



                  <?php

                  }
                  ?>
                  <tr>
                    <td>اجمالي</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><?php echo number_format($Total, 0); ?></td>
                    <td><?php echo number_format($Totalvar, 0); ?></td>
                  </tr>
                </tbody>
                </tfoot>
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

      <button type="submit" onclick="printDiv('printableArea')" class="btn btn-default">طباعة</button>

      <!-- /.box-body -->

      <!-- /.box-footer-->
    </div>
    <!-- /.box -->

  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php
ShowFoot();
?>
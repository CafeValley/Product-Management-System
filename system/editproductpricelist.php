<?php
require_once "config.php";
require_once "funcconstatic.php";
require_once "checkiffromup.php";
?>

<?php

ShowHead("تغير الاسعار بالصنف");

?>
<!-- =============================================== -->

<!-- Left side column. contains the sidebar -->
<!-- here is the  -->
<?php supersidebar('proprice', 'pricealllist'); ?>

<!-- =============================================== -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      صفحة تغير الاسعار
      <small>تغير الاسعار بالصنف</small>
    </h1>
  </section>


  <!-- Main content -->
  <section class="content">


    <!-- Default box -->
    <div class="box">
      <div class="box-header with-border">



      </div>
      <div class="box-body">

        <div class="box-body">

          <div class="box">
            <?php


            if (isset($_POST['proudctnameboxselect'])) {
              $nameofcata = $_POST['proudctnameboxselect'];
              $cataid = catafromnametoid($nameofcata);
              $where = "where `cataid`= $cataid  and `active` = 1 ";
            } else

              $where = " ";

            ?>
            <form method='POST' action="editproductpricelist.php">
              <div class="form-group">


                <div class="col-sm-10">

                  <input name="proudctnameboxselect" type="text" value="<?php if (isset($_POST['proudctnameboxselect'])) {
                                                                          echo $_POST['proudctnameboxselect'];
                                                                        } ?>" list="cars2" class="form-control" />
                  <button name="upone" type="submit" class="btn btn-info pull-right">بحث</button>

                  <?php listofcatanamebox(); ?>

                </div>

                <label for="inputPassword3" class="col-sm-2 control-label">صف المنتج</label>

              </div>


            </form>
            <!-- /.box-header -->
            <div class="box-body">


              <?php

              if (isset($_POST['bigE'])) {

                $pid         = array();
                $priceinarr   = array();
                $pricesoldarr = array();
                //print_r($_POST);
                $p     = 0;
                $psold = 0;
                foreach ($_POST as $key => $value) {

                  $key1 = preg_replace('/[0-9]+/', '', $key);

                  $key2 = preg_replace("/[^0-9]/", "", $key);

                  if ($key1 == "pin") {
                    if ($value != "")
                      $priceinarr[$p] = $value;
                    else
                      $priceinarr[$p] = 0;
                    $p++;
                  }
                  if ($key1 == "psold") {
                    if ($value != "") {
                      $pid[$psold] = $key2;
                      $pricesoldarr[$psold] = $value;
                    } else
                      $pricesoldarr[$psold] = 0;
                    $psold++;
                  }
                }

                $max = sizeof($priceinarr);

                //print_r($priceinvar);
                //print_r($priceinvar[1]);

                echo "<br>";
                echo "<br>";
                echo "<br>";
                echo "<br>";
                for ($z = 0; $z <= ($max - 1); $z++) {
                  $proudactid   = $pid[$z];
                  $priceinvar   = $priceinarr[$z];
                  $pricesoldvar = $pricesoldarr[$z];
                  $cataid       = $_POST['cataid'];


                  $sqlcheck = "SELECT `pricein`, `pricetobesold` FROM `productprice` where `cataid`= $cataid and `idprod` = '$proudactid'  and `active` = 1  ";
                  $resultcheck  = mysqli_query($link, $sqlcheck);
                  $rowcheck     = mysqli_fetch_array($resultcheck);
                  $pinfromdb   = $rowcheck['pricein'];
                  $pfromdb     = $rowcheck['pricetobesold'];

                  if (($pfromdb != $pricesoldvar) or ($pinfromdb != $priceinvar)) {
                    $querytochangeactive = "UPDATE `productprice` SET `active` = '0' WHERE `idprod` = '$proudactid'";
                    mysqli_query($link, $querytochangeactive);
                    $querytogetitin = "INSERT INTO `productprice`(`idprod`, `pricein`, `pricetobesold`, `active`, `cataid`,`user_namel`,`timedofa`) 
				                                    VALUES ('$proudactid','$priceinvar','$pricesoldvar','1','$cataid','$suser_name',now())";
                    mysqli_query($link, $querytogetitin);
                    messagedisplaying('تم تعديل البيانات بنجاح', 3);
                  }
                }
              }

              if (isset($_POST['upone'])) {

              ?>
                <form action="editproductpricelist.php" method="POST">
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th>الرقم</th>
                        <th>اسم المنتج</th>
                        <th>سعر الشراء</th>
                        <th>سعر البيع</th>
                        <th>صنف المنتج</th>
                      </tr>

                    </thead>
                    <tbody>

                      <?php
                      $sqlin = "SELECT `id`, `idprod`, `pricein`, `pricetobesold`, `active`, `cataid`, `user_namel`, `timedofa` FROM `productprice` $where  ";
                      $resultproudact = mysqli_query($link, $sqlin);
                      $countx = 1;

                      while ($rowproudact   = mysqli_fetch_array($resultproudact)) {
                        $priceid = $rowproudact['id'];
                        $proudactid = $rowproudact['idprod'];
                        $pricesoldvar = $rowproudact['pricetobesold'];
                        $priceinvar   = $rowproudact['pricein'];
                        $cataid       = $rowproudact['cataid'];
                        //here to get the price and the quanit from the other talbes
                        //using the id 


                        //to set the variables


                        $categoryvar = catafromidtoname($cataid);
                        $proudactName = getproductnamefromid($proudactid);


                      ?>

                        <tr>
                          <input name="cataid" type="hidden" value="<?php echo $cataid; ?>" />
                          <input name="proudctnameboxselect" type="hidden" value="<?php echo $_POST['proudctnameboxselect']; ?>" />

                          <td><?php echo $countx; ?>.</td>
                          <td><?php echo $proudactName; ?></td>

                          <td> <input type="text" name="pin<?php echo $proudactid; ?>" value="<?php echo $priceinvar; ?>" class="form-control"> </td>
                          <td> <input type="text" name="psold<?php echo $proudactid; ?>" value="<?php echo $pricesoldvar; ?>" class="form-control"> </td>

                          <td><?php echo $categoryvar; ?></td>


                        </tr>


                      <?php
                        $countx += 1;
                      }

                      ?>
                      <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td><button name="bigE" type="submit" class="btn btn-warning">تعديل</button></td>
                      </tr>
                </form>
              <?php

              }
              ?>
              </tbody>
              </tfoot>
              </table>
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
</div>
<!-- /.content-wrapper -->

<?php
ShowFoot();
?>
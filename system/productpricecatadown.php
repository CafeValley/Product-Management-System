<?php 
require_once "config.php"; 
require_once "funcconstatic.php";
require_once "checkiffromup.php";
?>

<?php 

ShowHead("سعر بالنسبه نقص");

?>
  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('proprice','pricecatadown');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        صفحة تغير الاسعار 
        <small>نقص سعر صنف بالنسبة المئوية</small>
      </h1>
     
    </section>

    <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
         

          
        </div>
        <div class="box-body">
          <form class="form-horizontal" action = "dbproductpricecatadown.php" method = "POST">
              <div class="box-body">
  
			  <?php
				if (isset($_GET['RID']))
				{
					messagedisplaying('تم التغير بنجاح',4);
				}
				?>

                <div class="form-group">

                        <div class="col-sm-10">
                            <input name="proudctnameboxselect" type="text" required list="cars" class="form-control"/>

                            <?php listofcatanamebox(); ?>
                        </div>
                        <label for="inputPassword3" class="col-sm-2 control-label">صف المنتج</label>
                    </div>
 

                <div class="form-group">
                  <div class="col-sm-10">
                  <input type="text" name = "newboughtprice" class="form-control" required id="Id" placeholder="نسية النقص">
                  </div>
				     <label for="inputPassword3" class="col-sm-2 control-label">نسية النقص</label>
                </div>

                
              </div>
              <?php 
            
            if (isset($_GET['cataid']))
            {
              $cataid = $_GET['cataid'];
              echo "<table class='table table-bordered table-striped'>";
              echo "<thead>";
              echo 	"<th>اسم المنتج</th>";
              echo 	"<th>سعر الشراء</th>";
              echo 	"<th>سعر البيع</th>";
              echo "</thead><tbody>";
              
            
              
              $sqlprince = "SELECT `idprod`, `pricein`, `pricetobesold` FROM `productprice` WHERE `cataid` = $cataid and active = 1";                    
              $resultprice = mysqli_query($link, $sqlprince);
              while($rowprice = mysqli_fetch_array($resultprice))
              {
                $priceproid = $rowprice['idprod'];
                $pricesold = $rowprice['pricetobesold'];
                $pricebought = $rowprice['pricein'];
                echo "<tr>";
                echo "<td>".productidtoname($priceproid)."</td>";
                echo "<td>".$pricebought."</td>";
                echo "<td>".$pricesold."</td>";
                echo "</tr>";
              }
              echo "</tbody></table>";

            }
            ?>
              </div>
              <!-- /.box-body -->
              <div class="box-footer">
                <button type="reset" class="btn btn-default">الغاء</button>
                <button type="submit" class="btn btn-info pull-right">تغير</button>
              </div>
          
              <!-- /.box-footer -->
            </form>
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
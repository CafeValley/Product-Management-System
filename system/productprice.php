<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";
?>

<?php 

ShowHead("التسعير");

?>
  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('proprice','Add');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        صفحة تغير الاسعار 
        <small>تغير سعر منج معين</small>
      </h1>
     
    </section>

    <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
         

          
        </div>
        <div class="box-body">
          <form class="form-horizontal" action = "dbproductprice.php" method = "POST">
              <div class="box-body">
  
			  <?php
				if (isset($_GET['RID']))
				{
          $text ="تم التعديل  ";
				$text = $text."  ";
        $text =$text."سعر الشراء:".$_GET['pricebought']."سعر البيع:".$_GET['priceold'];
          messagedisplaying($text,12);
        }
				?>
                <?php
                the3selects();
                ?>
		

                <div class="form-group">
                  <div class="col-sm-10">
                  <input type="text" required name = "newboughtprice" class="form-control" id="Id" placeholder="سعر الشراء الجديد">
                  </div>
				     <label for="inputPassword3" class="col-sm-2 control-label">سعر الشراء الجديد</label>
                </div>

                <div class="form-group">
                 <div class="col-sm-10">
                  <input type="text" required name = "newsoldprice" class="form-control" id="Id" placeholder="سعر البيع الجديد">
                  </div>
				      <label for="inputPassword3" class="col-sm-2 control-label">سعر البيع الجديد</label>
                </div>

           
              
              </div>
              
              </div>
              <!-- /.box-body -->
              <div class="box-footer">
                <button type="reset" class="btn btn-default">الغاء</button>
                <button type="submit" class="btn btn-info pull-right">اضافة</button>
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
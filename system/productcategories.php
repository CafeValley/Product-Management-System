<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";
?>

<?php 

ShowHead("الاصناف");

?>
  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('procata','Add');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        صفحة اصناف المبيعات
        <small>اضافة</small>
      </h1>
    
    </section>

    <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
         

          
        </div>
        <div class="box-body">
          <form class="form-horizontal" action = "dbproductcategories.php" method = "POST">
              <div class="box-body">
  
			  <?php
				if (isset($_GET['RID']))
				{
					messagedisplaying('تم ادخال البيانات بنجاج',4);
				}
				?>
                
				
				  <div class="form-group">
                
                  <div class="col-sm-10">
                    <input type="text" required name = "productcata" class="form-control" id="inputEmail3" placeholder="صنف المنتج ">
                  </div>
                  <label for="inputEmail3" class="col-sm-2 control-label">صنف المنتج </label>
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
<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";
?>

<?php 

ShowHead("المنتجات");

?>

  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('proname','Add');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        صفحة المنتجات
        <small>أضافه</small>
      </h1>
     
    </section>

    <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
         
          
        </div>
        <div class="box-body">
          <form class="form-horizontal" action = "dbproductname.php" method = "POST">
              <div class="box-body">
  
			  <?php
				if (isset($_GET['RID']))
				{
					messagedisplaying('تم ادخال البيانات بنجاج',4);
				}
         if (isset($_GET['error']))
           seterror($_GET['error']);
				?>
                
				<div class="form-group">
    
                  <div class="col-sm-10">
                  <input type="text" name = "productname" class="form-control" id="Id" required placeholder="اسم المنتج">
                  
                  </div>
                  <label for="inputEmail3" class="col-sm-2 control-label">اسم المنتج</label>
                </div>

                <div class="form-group">
               

                  <div class="col-sm-10">
                  <input type="text" name = "pricebuyproduct" class="form-control" id="Id" required placeholder="سعر شراء المنتج">
                  </div>
                  <label for="inputPassword3" class="col-sm-2 control-label">سعر شراء المنتج</label>
                </div>

                <div class="form-group">
                 

                  <div class="col-sm-10">
                  <input type="text" name = "pricesellproduct" class="form-control" id="Id" required placeholder="سعر بيع المنتج">
                  </div>
                  <label for="inputPassword3" class="col-sm-2 control-label">سعر بيع المنتج</label>
                </div>
				
				
			     
                <div class="form-group">
                  <div class="col-sm-10">
                    <input type="text" name = "productqanti" class="form-control" id="inputEmail3" required placeholder="كمية المنتج ">
                  </div>
                  <label for="inputEmail3" class="col-sm-2 control-label">كمية المنتج </label>
                </div>

				
				  
                <div class="form-group">
                 
                 <div class="col-sm-10">
                 <?php listofcata();?>
                 </div>
                 <label for="inputPassword3" class="col-sm-2 control-label">صف المنتج</label>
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
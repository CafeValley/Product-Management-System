<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";
?>

<?php 

ShowHead("حذف الاصناف");

?>
  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('procata','delete');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
      صفحة اصناف المبيعات
        <small>حذف</small>
      </h1>
    </section>

	
    <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
         

          
        </div>
        <div class="box-body">
           <form class="form-horizontal" action = "deleteproductcategories.php" method = "POST">
              <div class="box-body">
  
			   <div class="box">
			     
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example2" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>الرقم</th>
                  
				   <th>صنف المنتج</th>
				  
				
                </tr>
                </thead>
                <tbody>
				
			
				
				
				<?php
				if (isset($_POST['E']))
				{
					//print_r($_POST);
					$idprocat        = $_POST['idprocat'];
					$productcata  = $_POST ['productcata'];
					
					
						
				$querytodelete = "DELETE FROM `productcategory` WHERE `id`='$idprocat'";
				mysqli_query($link,$querytodelete);
					messagedisplaying('تم حذف البيانات بنجاح',1);
				}
				
				 $resultproudact = mysqli_query($link, "SELECT * FROM `productcategory` order by `cname`");
													
                    $countx = 0;
                    while ($rowproduct   = mysqli_fetch_array($resultproudact))
                    {
						$countx += 1;
						
						$idprocat         = $rowproduct['id'];
						$productcata  = $rowproduct  ['cname'];
                     
						
						
						
						?>
						<form action = "deleteproductcategories.php" method = "POST">
                        <tr>
							
                            <input name = "idprocat" type = "hidden" value = "<?php echo $idprocat;?>">
                            
							<td><?php echo $countx;?>.</td>
							
							<td><?php echo $productcata ;?></td>
                            <td>
							<button name = "E" type = "submit" class = "btn btn-danger">حذف</button>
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
  
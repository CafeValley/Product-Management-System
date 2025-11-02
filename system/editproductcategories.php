<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";
?>

<?php 

ShowHead("تغيير الاصناف");

?>
  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('procata','edit');?>

  <!-- =============================================== -->



  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
       صفحة اصناف المبيعات
        <small>تعديل</small>
      </h1>
    </section>

	
    <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
         

          
        </div>
        <div class="box-body">
           <form class="form-horizontal" action = "editproductcategories.php" method = "POST">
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
					$idvar         = $_POST['idvar'];
					$productcata  = $_POST ['productcata'];
					
					
						$querytoupdate = "UPDATE `productcategory` SET `cname` ='$productcata' WHERE `id`='$idvar '";
				        mysqli_query($link,$querytoupdate);
						
					messagedisplaying('تم تعديل البيانات بنجاح',3);
				}
				
				 $resultproudact = mysqli_query($link, "SELECT * FROM `productcategory` order by `cname` ");
													
                    $countx = 0;
                    while ($rowproduct   = mysqli_fetch_array($resultproudact))
                    {
						$countx += 1;
						
						$idvar         = $rowproduct['id'];
						$productcata  = $rowproduct  ['cname'];
                     
						
						
						
						?>
						<form action = "editproductcategories.php" method = "POST">
                        <tr>
							
                            <input name = "idvar" type = "hidden" value = "<?php echo $idvar;?>">
                            
							<td><?php echo $countx;?>.</td>
							
							<div class="col-xs-3">
								<td> <input type="text" name = "productcata" value = "<?php echo $productcata;?>" class="form-control"> </td>
                            </div>
                            <td>
							<button name = "E" type = "submit" class = "btn btn-warning">تعديل</button>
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
 
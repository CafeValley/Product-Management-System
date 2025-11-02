<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";
?>

<?php 

ShowHead("حذف المنتجات");

?>

  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('proname','delete');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        صفحة المنتجات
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
           <form class="form-horizontal" action = "deleteproductname.php" method = "POST">
              <div class="box-body">
  
			   <div class="box">
			     
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example2" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>الرقم</th>
                  
				   <th>اسم المنتج</th>
				  
				
                </tr>
                </thead>
                <tbody>
				
			
				
				
				<?php
				if (isset($_POST['E']))
				{
					//print_r($_POST);
					$idproduct    = $_POST['idproduct'];
					$productnamevar  = $_POST ['productnamevar'];
					
					    //DELETE FROM `productname` WHERE 0
						
						$querytoupdate = "DELETE FROM `productname` WHERE `id`='$idproduct'";
				        mysqli_query($link,$querytoupdate);
						
					messagedisplaying('تم حذف البيانات بنجاح',1);
				}
				
				 $resultproudact = mysqli_query($link, "SELECT * FROM `productname` order by `pname`");
													
                    $countx = 0;
                    while ($rowproduct   = mysqli_fetch_array($resultproudact))
                    {
						$countx += 1;
						
						$idproduct    = $rowproduct['id'];
						$productnamevar  = $rowproduct  ['pname'];
                     
						
						
						
						?>
						<form action = "deleteproductname.php" method = "POST">
                        <tr>
							
                            <input name = "idproduct" type = "hidden" value = "<?php echo $idproduct;?>">
                            
							<td><?php echo $countx;?>.</td>
							
							<td><?php echo $productnamevar;?></td>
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
 
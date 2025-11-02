<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";
?>

<?php 

ShowHead("تغيير كميه");

?>
 <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('proquant','edit');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
   صفحة تغير الكميات
        <small>تغير كمية منتج</small>
      </h1>
    </section>

	
    <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
         

        </div>
        <div class="box-body">
           <form class="form-horizontal" action = "editproductquantity.php" method = "POST">
              <div class="box-body">
  
			   <div class="box">
			   
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example2" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>الرقم</th>
                  <th>اسم المنتج</th>
				   <th>كمية المنتج</th>
				   <th>صنف المنتج</th>

                </tr>
                </thead>
                <tbody>
				
				<?php
				if (isset($_POST['E']))
				{
					
					$proudactid      = $_POST['proudactid'];
          $cataidvar       = $_POST['cataidvar'];
          $numbervar       = $_POST['numbervar'];
					
					
			
          $Sqlquanchange = "UPDATE `productquantit` SET `numberin`='$numbervar'  WHERE `idprod` = '$proudactid' ";
					 mysqli_query ($link , $Sqlquanchange);
			      // $Sqlquanchange = "UPDATE `productquantit`  SET `active` = '0' WHERE `idprod` = '$proudactid'";
          
				  	messagedisplaying('تم تعديل البيانات بنجاح',3);
				  }
				  $resultproudact = mysqli_query($link, "SELECT `id`, CONCAT(UCASE(LEFT(`pname`, 1)), SUBSTRING(`pname`, 2)) as pname
                                                    FROM `productname` order by `pname` ");
													
                  $countx = 1;
           while ($rowproudact   = mysqli_fetch_array($resultproudact))
            {
						$proudactid = $rowproudact['id'];
						//here to get the quanitity from the other talbes
						//using the id 
						$quantityquery = "SELECT `id`, `idprod`, `numberin`,`cataid` FROM `productquantit` WHERE `idprod` = '$proudactid' ";
						$resultquantity= mysqli_query($link, $quantityquery);
						$rowquantity   = mysqli_fetch_array($resultquantity);
                         //to set the variables
          
						$cataidvar       = $rowquantity['cataid'];
						$numbervar       = $rowquantity['numberin'];
             
						$categoryvar = catafromidtoname($cataidvar);						
						$proudactName = $rowproudact  ['pname'];
					
						?>
						<form action = "editproductquantity.php" method = "POST">
                        <tr>
						
						    <input name = "cataid"     type = "hidden" value = "<?php echo $cataid;?>">
					      <input name = "proudactid" type = "hidden" value = "<?php echo $proudactid;?>">
						
						  <td><?php echo $countx;?>.</td>
                          <td><?php echo $proudactName;?></td>
                          
							
								<td> <input type="text" name = "numbervar" value = "<?php echo $numbervar;?>" class="form-control"> </td>
              
							 <td><?php echo $categoryvar;?></td>
							 <td><button name = "E" type = "submit" class = "btn btn-warning">تعديل</button>
                 </tr>
							</form>
							<?php
								$countx += 1;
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
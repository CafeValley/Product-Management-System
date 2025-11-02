<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";

ShowHead("تغيير كميه");

?>
 <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('proquant','limmitlimmit');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
   صفحة الحد الادني الكميات
        <small>تحدد</small>
      </h1>
    </section>

	
    <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
         

        </div>
        <div class="box-body">
           <form class="form-horizontal" action = "setproductquantitylimit.php" method = "POST" onSubmit='return confirm("هل انت متاكد تريد ان تضع الحد الادنى؟")'>
              <div class="box-body">
  
			   <div class="box">
			   
            <!-- /.box-header -->
            <div class="box-body">
              <p>ملحوظه :->
              <?php spacingformat(3);?>
            لالغاء الحد , الرجاء تغير الكميه الي -1</p>
              <table id="example2" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>الرقم</th>
                  <th>اسم المنتج</th>
                  <th>كمية المنتج</th>
                  <th>الحد</th>
                  <th>صنف المنتج</th>
                </tr>
                </thead>
                <tbody>
				
				<?php
				if (isset($_POST['E']))
				{
				//	print_r($_POST);
					$proudactid      = $_POST['proudactid'];
          $cataidvar       = $_POST['cataid'];
          $numbervar       = $_POST['limitset'];
          
          $limitquan = getlimmitquantit($proudactid,$cataidvar);
          if (isset($limitquan))
          {
            $Sqlquanchange = "UPDATE `productquantitlimit` SET `limitnumber`='$numbervar' WHERE `idprod`='$proudactid' and `cataid`='$cataidvar' ";
          }
          else
            $Sqlquanchange = "INSERT INTO `productquantitlimit`(`idprod`, `limitnumber`, `cataid`) VALUES ('$proudactid','$numbervar','$cataidvar')";

          mysqli_query ($link , $Sqlquanchange);
          
          // $Sqlquanchange = "UPDATE `productquantit`  SET `active` = '0' WHERE `idprod` = '$proudactid'";
          
				  	messagedisplaying('تم وضع الحد الادنى بنجاح',3);
				  }
				  $resultproudact = mysqli_query($link, "SELECT `id`, `idprod`, `numberin`, `cataid`, `user_namel`, `timedofa` FROM `productquantit` ");
													
                  $countx = 1;
           while ($rowproudact   = mysqli_fetch_array($resultproudact))
            {
						$proudactid = $rowproudact['idprod'];
						//here to get the quanitity from the other talbes
						//using the id 
						             //to set the variables
          
						$cataidvar       = $rowproudact['cataid'];
						$numbervar       = $rowproudact['numberin'];
             
						$categoryvar = catafromidtoname($cataidvar);						
						$proudactName = getproductnamefromid($proudactid);
					
             $limitquan = getlimmitquantit($proudactid,$cataidvar);
						
                  ?>
						<form action = "setproductquantitylimit.php" method = "POST" onSubmit='return confirm("هل انت متاكد تريد ان تضع الحد الادنى؟")'>
                        <tr>
						
						    <input name = "cataid"     type = "hidden" value = "<?php echo $cataidvar;?>">
					      <input name = "proudactid" type = "hidden" value = "<?php echo $proudactid;?>">
						
						  <td><?php echo $countx;?>.</td>
                          <td><?php echo $proudactName;?></td>
                          
							
								<td> <?php echo $numbervar;?></td>
              
							 
							 
               <td> <input type="text" name = "limitset" value = "<?php echo $limitquan;?>" class="form-control"> </td>
							 <td><?php echo $categoryvar;?></td>
                          <td><button name = "E" type = "submit" class = "btn btn-warning">وضع الحد</button>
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

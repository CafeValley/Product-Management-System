<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";
?>

<?php 

ShowHead("تغير الاسعار");

?>
 <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('proprice','edit');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
       صفحة تغير الاسعار
        <small>تغير سعر كل المنتجات</small>
      </h1>
    </section>

	
    <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
         

          
        </div>
        <div class="box-body">
           <form class="form-horizontal" action = "editproductprice.php" method = "POST">
              <div class="box-body">
  
			   <div class="box">
			     <?php
				if (isset($_GET['RID']))
				{
					
				}
				?>
            <!-- /.box-header -->
            <div class="box-body">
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
				if (isset($_POST['E']))
				{
					//print_r($_POST);
					$proudactid   = $_POST['proudactid'];
					$priceinvar   = $_POST['priceinvar'];
					$pricesoldvar = $_POST['pricesoldvar'];
					$cataid       = $_POST['cataid'];
					
				
				$querytochangeactive = "UPDATE `productprice` SET `active` = '0' WHERE `idprod` = '$proudactid'";
				mysqli_query($link,$querytochangeactive);
				
				$querytogetitin = "INSERT INTO `productprice`(`idprod`, `pricein`, `pricetobesold`, `active`, `cataid`,`user_namel`,`timedofa`) 
				                                    VALUES ('$proudactid','$priceinvar','$pricesoldvar','1','$cataid','$suser_name',now())";
	
				mysqli_query($link,$querytogetitin);
								
					messagedisplaying('تم تعديل البيانات بنجاح',3);
				}
				
				 $resultproudact = mysqli_query($link, "SELECT `id`, CONCAT(UCASE(LEFT(`pname`, 1)), SUBSTRING(`pname`, 2)) as pname
                                                    FROM `productname` order by `pname` ");
													
                    $countx = 1;
                    while ($rowproudact   = mysqli_fetch_array($resultproudact))
                    {
						

						$proudactid = $rowproudact['id'];
						//here to get the price and the quanit from the other talbes
						//using the id 
						$pricequery = "SELECT `id`, `idprod`, `pricein`, `pricetobesold`, `active`, `cataid` FROM `productprice` WHERE `idprod` = $proudactid and `active` = 1";
						$resultprice = mysqli_query($link, $pricequery);
						$rowprice   = mysqli_fetch_array($resultprice);
						//to set the variables
						$pricesoldvar = $rowprice['pricetobesold'];
						$priceinvar   = $rowprice['pricein'];
						$cataid       = $rowprice['cataid'];

						$categoryvar = catafromidtoname($cataid);						
						$proudactName = $rowproudact  ['pname'];
						
						?>
						<form action = "editproductprice.php" method = "POST">
                        <tr>
											 	 
					        <input name = "cataid"     type = "hidden" value = "<?php echo $cataid;?>">
                  <input name = "proudactid" type = "hidden" value = "<?php echo $proudactid;?>">
                            
							<td><?php echo $countx;?>.</td>
							<td><?php echo $proudactName;?></td>
							
							
								<td> <input type="text" name = "priceinvar" value = "<?php echo $priceinvar;?>" class="form-control"> </td>
              
								<td> <input type="text" name = "pricesoldvar" value = "<?php echo $pricesoldvar;?>" class="form-control"> </td>
              
							 <td><?php echo $categoryvar;?></td>
						
                            <td>
							<button name = "E" type = "submit" class = "btn btn-warning">تعديل</button>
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
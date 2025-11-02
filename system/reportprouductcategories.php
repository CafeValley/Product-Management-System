<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
?>

<?php 

ShowHead("تقرير الاصناف");

?>
  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
      <?php supersidebar('Proreport','productcata');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        صفحة التقارير 
        <small>تقرير اصناف المبيعات</small>
      </h1>
     
    </section>

     <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
         

          
        </div>
       <div class="box-body">
          <form class="form-horizontal" action = "reportprouductcategories.php" method = "POST">
                <button type="submit" onclick="printDiv('printableArea')" class="btn btn-default">طباعة</button>

            <div id="printableArea" class="box-body" style="font-family:'Droid Arabic Naskh', serif;">
              <div class="box-body">	  
				 <!-- /.box-header -->
			<div class="box-body">
              <table id="example2" class="table table-bordered table-hover">
                  <center>
                <font size="7"  color="black"><?php global $SYSTEM_NAME; echo htmlspecialchars($SYSTEM_NAME, ENT_QUOTES, 'UTF-8'); ?></font>
                 </center>
               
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
				  
					$idvar           = $_POST['idvar'];
					$producttnamevar = $_POST['producttnamevar'];
					$producttname    = $_POST['producttname'];
				
			
	               
		
					messagedisplaying('Data for price , Edited',2);
				}
				
				 $resultproudact = mysqli_query($link, "SELECT `id`, CONCAT(UCASE(LEFT(`cname`, 1)), SUBSTRING(`cname`, 2)) as cname
                                                    FROM `productcategory` order by `cname` ");
													
                    $countx = 1;
                    while ($rowproudact   = mysqli_fetch_array($resultproudact))
                    {
						
						$proudactid = $rowproudact['id'];
						$categoryvar = $rowproudact['cname'];
					
						?>
						
                        <tr>
								
                            <input name = "idvar" type = "hidden" value = "<?php echo $idvar ;?>">
                            <td><?php echo $countx;?>.</td>
						
						    <td><?php echo $categoryvar;?></td>
							
							
				
							<?php
							$countx += 1;
							}
                            ?>
               </tbody>
        </tfoot>
              </table>
			  
			   <div class="box-footer">
               
              </div>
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
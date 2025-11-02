<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";
?>

<?php 

ShowHead("حذف الدفعيات لموردين");

?>

  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('propay','manfdelete');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        صفحة الدفعيات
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
           <form class="form-horizontal" action = "deleteproductmanfactuer.php" method = "POST">
              <div class="box-body">
  
			   <div class="box">
			     
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example2" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>الرقم</th>
				   <th>اسم المورد</th>
				  <th>الفاتوره</th>
				  <th>حركة المال</th>
				  <th>تاريخ السحب</th>
				  <th>تاريخ السداد</th>
				  <th>ملحوظه</th>
				
                  
                </tr>
                </thead>
                <tbody>
				
			
				
				
				<?php
				if (isset($_POST['E']))
				{
					//print_r($_POST);

          $idvar            = $_POST['idvar'];
          $querytodelete = "DELETE FROM `manfacdelaypayment` WHERE `id` = '$idvar'";
				    
          mysqli_query($link,$querytodelete);
						
					messagedisplaying('تم حذف البيانات بنجاح',1);
				}
				
				 $resultproudact = mysqli_query($link, "SELECT `id`, `manfname`, `manfamount`, `inorout`, date(`manfdate`) as manfdate, date(`manfdate2nd`) as manfdate2nd, `note`, `active`, `user_namel`, `timedofa` FROM `manfacdelaypayment` order by `manfname` ");
													
                    $countx = 0;
                    while ($rowproduct   = mysqli_fetch_array($resultproudact))
                    {
                      $countx += 1;
                      $idvar       = $rowproduct['id'];
                      $manfname    = $rowproduct['manfname'];
                      $manfamount  = $rowproduct['manfamount'];
                      $inout       = $rowproduct['inorout'];
                      $manfdate    = $rowproduct['manfdate'];
                      list($manfyear, $manfmonth, $manfday) = explode("-", $manfdate);
                      
                      $manfdate2nd = $rowproduct['manfdate2nd'];
                      list($manf2ndyear, $manf2ndmonth, $manf2ndday) = explode("-", $manfdate2nd);
                      
                      $manfnote    = $rowproduct['note'];
                  ?>
                  <form action = "deleteproductmanfactuer.php" method = "POST">
                    <tr>
                      <input name = "idvar" type = "hidden" value = "<?php echo $idvar;?>">
                      <td><?php echo $countx;?>.</td>
                      
							<td><?php echo $manfname;?></td>
							<td><?php echo $manfamount;?></td>
							<td><?php echo naminginoroutman($inout);?></td>
							<td><?php echo $manfdate;?></td>
               <td><?php echo $manfdate2nd;?></td>           
               <td><?php echo $manfnote;?></td>           
						
							
							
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
 
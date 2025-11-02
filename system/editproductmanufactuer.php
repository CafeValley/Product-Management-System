<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";
?>

<?php 

ShowHead(" تغير الدفعيات لموردين");

?>

  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('propay','manfedit');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
       صفحة الدفعيات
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
           <form class="form-horizontal" action = "editproductmanufactuer.php" method = "POST">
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
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if (isset($_POST['E']))
                  {
              //idvar,manfname,manfamount,inoroutvar,mannote
                    $idvar       = $_POST['idvar'];
                    $manfname    = $_POST['manfname'];
                    $manfamount  = $_POST['manfamount'];
                    $inout       = $_POST['inoroutvar'];
                    $manfnote    = $_POST['mannote'];
                   
                    $manfdate    = changedateformate(Eatdayformat($_POST['Day'],$_POST['Month'],$_POST['Year']));
                    $manfdate2nd = changedateformate(Eatdayformat($_POST['Day2nd'],$_POST['Month2nd'],$_POST['Year2nd']));
                    

                    $querytoupdate = "UPDATE `manfacdelaypayment` SET `manfname`='$manfname',`manfamount`='$manfamount',`inorout`= '$inout',`manfdate`='$manfdate',`manfdate2nd`='$manfdate2nd',`note`= '$manfnote' WHERE `id` = '$idvar'";
	
                    mysqli_query($link,$querytoupdate);
						
					
					messagedisplaying('تم تعديل البيانات بنجاح',3);
				}
				//
				 $resultproudact = mysqli_query($link, "SELECT `id`, `manfname`, `manfamount`, `inorout`, date(`manfdate`) as manfdate, date(`manfdate2nd`) as manfdate2nd, `note`, `active`, `user_namel`, `timedofa` FROM `manfacdelaypayment` order by `manfname`  ");
													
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
						<form action = "editproductmanufactuer.php" method = "POST">
                        <tr>
							
                            <input name = "idvar" type = "hidden" value = "<?php echo $idvar;?>">
                            
                          <td><?php echo $countx;?>.</td>
                          <td> <input type="text" name = "manfname" value = "<?php echo $manfname;?>" class="form-control"> </td>
                          <td> <input type="text" name = "manfamount" value = "<?php echo $manfamount;?>" class="form-control"> </td>
                          
                          <td width = '8%'> 
                            <input type="radio" name="inoroutvar" <?php if ($inout == 23 ) echo "checked";?> value="23"> مطالب
                            <input type="radio" name="inoroutvar" <?php if ($inout == 12 ) echo "checked";?> value="12"> ايداع        
                          </td>

                          <td width = '25%'><?php if (isset($manfyear))
	                         DisplaySelectedDate("",$manfday,$manfmonth,$manfyear);
                             else
	                         DisplayDate("");?></td>
                          
                          <td width = '25%'><?php if (isset($manfdate2nd))
	                         DisplaySelectedDate2nd("",$manf2ndday,$manf2ndmonth,$manf2ndyear);
                             else
	                         DisplayDate2nd("");?></td>
							
                          <td> <input type="text" name = "mannote" value = "<?php echo $manfnote;?>" class="form-control"> </td>

                          <td>
                            <button name = "E" type = "submit" class = "btn btn-warning">تعديل</button>
                          </td>
                  </form>

                  <?php
                    }
                  ?>

                </tbody>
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
 
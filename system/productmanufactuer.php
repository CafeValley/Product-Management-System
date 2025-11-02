<?php 

require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";


 //to get the deadlist for the man's names 
       
$Sqlgetman = "SELECT `id`, `manfname`, `manfamount` FROM `manfacdelaypayment` ";
$retogetname = mysqli_query($link, $Sqlgetman);
$countd = 0;
while ($manrow = mysqli_fetch_array($retogetname))
{
  $mannamefrominlist = $manrow['manfname'];
  if ($countd == 0)
  {
    echo "<datalist id='manslist'>";
    $countd++;
  } else { ?>
  <option><?php echo $mannamefrominlist; ?></option>
  <?php } 
}
echo "</datalist>";

?>




  <?php
ShowHead("الموردين");

?>
  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('propay','manfadd');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        صفحة الموردين
        <small>حسابات الموردين</small>
      </h1>
     
    </section>

    <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
         

          
        </div>
        <div class="box-body">
          <form class="form-horizontal" action = "dbproductmanufactuer.php" method = "POST">
              <div class="box-body">
  
			  <?php
				if (isset($_GET['RID']))
				{
					messagedisplaying('تم ادخال البيانات بنجاج',4);
				}
        
				?>
               
				<div class="form-group">
				 <div class="col-sm-10">
				 <input type="text" required  name = "manfname" class="form-control" list="manslist" id="Id" placeholder="اسم المورد">
                  </div>
				     <label for="inputEmail3" class="col-sm-2 control-label">اسم المورد</label>
                </div>

                <div class="form-group">
				 <div class="col-sm-10">
                <input type="text" name = "manamount" class="form-control" id="Id" placeholder="المقدار">
                  </div>
				   <label for="inputPassword3" class="col-sm-2 control-label">المقدار</label>
                </div>

       <?php DisplayDate("تاريخ سحب البضاعة"); ?>
                
       <?php DisplayDate2nd("تاريخ السداد"); ?>
                 <div class="form-group">
             
             <div class="col-sm-10">
             <input type="radio" name="inotout" value="23"> مطالبه
                            
             <input type="radio" name="inotout" value="12"> سداد
             </div>
         <label for="inputEmail3" class="col-sm-2 control-label">حركة المال</label>
           </div>
                
                <div class="form-group">
				 <div class="col-sm-10">
                    <input type="text" name = "mandesc" class="form-control" id="inputEmail3" placeholder="ملحوظة ">
                  </div>
				      <label for="inputEmail3" class="col-sm-2 control-label">ملحوظة </label>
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
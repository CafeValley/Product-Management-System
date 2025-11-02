<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";
?>

<?php 

ShowHead("حذف الدفعيات");

?>

  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('propay','delete');?>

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
           <form class="form-horizontal" action = "deleteproductpayment.php" method = "POST">
              <div class="box-body">
  
			   <div class="box">
			     
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example2" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>الرقم</th>
				   <th>اسم العميل</th>
				  <th>مصدر الحساب</th>
				  <th>طريقة الدفع</th>
				  <th>ملحوظة </th>
				  <th>المقدار</th>
				<th>حركة المال</th>
				<th>التاريخ</th>
				
				
                </tr>
                </thead>
                <tbody>
				
			
				
				
				<?php
				if (isset($_POST['E']))
				{
					//print_r($_POST);
					  
            $idvar            = $_POST['idvar'];
						$accountnamevar   = $_POST['accountnamevar'];
            $accountrootvar   = $_POST['accountrootvar'];
						$methodvar        = $_POST['methodvar'];
						$accountdescvar   = $_POST['accountdescvar'];
						$accountamountvar = $_POST['accountamountvar'];
						$inoroutvar       = $_POST['inoroutvar'];
						$accountdatevar       = changedateformate(Eatdayformat($_POST['Day'],$_POST['Month'],$_POST['Year']));
					
					
					
						
						$querytodelete = "DELETE FROM `accountp` WHERE `id`='$idvar'";
				        mysqli_query($link,$querytodelete);
						
					messagedisplaying('تم حذف البيانات بنجاح',1);
				}
				
				 $resultproudact = mysqli_query($link, "SELECT `id`, `accountname`, `accountroot`, `method`, `accountdesc`, `accountamount`, `inorout`, date(`accountdate`) as accountdate , `user_namel`, `timedofa` FROM `accountp` order by `accountname`");
													
                    $countx = 0;
                    while ($rowproduct   = mysqli_fetch_array($resultproudact))
                    {
						$countx += 1;
						
						$idvar            = $rowproduct['id'];
						$accountnamevar   = $rowproduct['accountname'];
            $accountrootvar   = $rowproduct['accountroot'];
						$methodvar        = $rowproduct['method'];
						$accountdescvar   = $rowproduct['accountdesc'];
						$accountamountvar = $rowproduct['accountamount'];
						$inoroutvar       = $rowproduct['inorout'];
						
						//if ($inoroutvar =="12")
						//	return ("");
						//{
						
						//if ($inoroutvar =="23")
							
                        // }
						
						$accountdatevar   = $rowproduct['accountdate'];
						list($accountdatevaryear, $accountdatevarmonth, $accountdatevarday) = explode("-", $accountdatevar);
						
						
						?>
						<form action = "deleteproductpayment.php" method = "POST">
                        <tr>
							
                            <input name = "idvar" type = "hidden" value = "<?php echo $idvar;?>">
                          <td><?php echo $countx;?>.</td>
                          <td><?php echo $accountnamevar;?></td>
                          <td><?php echo $accountrootvar;?></td>
                          <td><?php echo $methodvar;?></td>
                          <td><?php echo $accountdescvar;?></td>
                          <td><?php echo $accountamountvar;?></td>
                          <td><?php echo naminginorout($inoroutvar);?></td>
                          <td><?php echo $accountdatevar;?></td>           

                          <td>
                            <button name = "E" type = "submit" class = "btn btn-danger">حذف</button>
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
 
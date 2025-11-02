<?php
require_once "config.php";
require_once "funcconstatic.php";
require_once "checkiffromup.php";
?>

<?php

ShowHead("تغير الدفعيات");

?>

  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('propay','edit');?>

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
           <form class="form-horizontal" action = "editproductpayment.php" method = "POST">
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
            $accountrootvar   = $_POST['sourceofcash'];
						$methodvar        = $_POST['methodvar'];
						$accountdescvar   = $_POST['accountdescvar'];
						$accountamountvar = $_POST['accountamountvar'];
						$inoroutvar       = $_POST['inoroutvar'];
						$accountdatevar       = changedateformate(Eatdayformat($_POST['Day'],$_POST['Month'],$_POST['Year']));

					$querytoupdate = "UPDATE `accountp` SET `accountname`='$accountnamevar',`accountroot`='$accountrootvar',`method`='$methodvar',`accountdesc`='$accountdescvar',`accountamount`='$accountamountvar',`inorout`='$inoroutvar',`accountdate`='$accountdatevar' WHERE `id`='$idvar'";
				        mysqli_query($link,$querytoupdate);


					messagedisplaying('تم تعديل البيانات بنجاح',3);
				}

				 $resultproudact = mysqli_query($link, "SELECT `id`, `accountname`, `accountroot`, `method`, `accountdesc`, `accountamount`, `inorout`, date(`accountdate`) as accountdate , `user_namel`, `timedofa` FROM `accountp` order by `accountname`");

                    $countx = 0;
                    while ($rowproduct   = mysqli_fetch_array($resultproudact))
                    {
						$countx += 1;

						$idvar             = $rowproduct['id'];
						$accountnamevar   = $rowproduct ['accountname'];
            $accountrootvar   = $rowproduct ['accountroot'];
						$methodvar        = $rowproduct ['method'];
						$accountdescvar   = $rowproduct ['accountdesc'];
						$accountamountvar = $rowproduct ['accountamount'];
						$inoroutvar       = $rowproduct ['inorout'];
						//if $inoroutvar ==1
						$accountdatevar      = $rowproduct ['accountdate'];
						list($accountdatevaryear, $accountdatevarmonth, $accountdatevarday) = explode("-", $accountdatevar);



						?>
						<form action = "editproductpayment.php" method = "POST">
                        <tr>

                            <input name = "idvar" type = "hidden" value = "<?php echo $idvar;?>">

							<td><?php echo $countx;?>.</td>


								<td> <input type="text" name = "accountnamevar" value = "<?php echo $accountnamevar;?>" class="form-control"> </td>


								<td width='14%'> <?php listofpaymenttypes($accountrootvar);?></td>


								<td> <input type="text" name = "methodvar" value = "<?php echo $methodvar;?>" class="form-control"> </td>


								<td> <input type="text" name = "accountdescvar" value = "<?php echo $accountdescvar;?>" class="form-control"> </td>


								<td> <input type="text" name = "accountamountvar" value = "<?php echo $accountamountvar;?>" class="form-control"> </td>

								<td width = '8%'>
             <input type="radio" name="inoroutvar" <?php if ($inoroutvar == 23 ) echo "checked";?> value="23"> سحب

             <input type="radio" name="inoroutvar" <?php if ($inoroutvar == 12 ) echo "checked";?> value="12"> ايداع

                          </td>


							<td width = '25%'><?php if (isset($accountdatevaryear))
	                         DisplaySelectedDate("",$accountdatevarday,$accountdatevarmonth,$accountdatevaryear);
                             else
	                         DisplayDate("");?></td>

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

<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
?>

<?php 

ShowHead("تقرير الموردين");

?>
  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
      <?php supersidebar('Proreport','manfdelay');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        صفحة التقارير 
        <small>تقرير ديون الموردين</small>
      </h1>
     
    </section>

     <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
        </div>
       <div class="box-body">
          <form class="form-horizontal" action = "reportmanfpaymentdelay.php" method = "POST">
            <?php 
            $where = "";
            if (isset($_POST['manfdelayname']))
            {
              $manfName = $_POST['manfdelayname'];
              listofmansdelayenhanced($manfName);
              if ($manfName == "nothing")
                $where = "";
              else
                $where = " where `manfname` = '$manfName'";
            }
            else 
            {
              listofmansdelayenhanced();
              $where = "";
            }
            ?>
             <button name = "killtempbut" type="submit" class="btn btn-default">بحث</button>
            </form>
		   <div id="printableArea" class="box-body" style="font-family:'Droid Arabic Naskh', serif;">
              <div class="box-body">	  
				 <!-- /.box-header -->
			<div class="box-body">
              <table id="example2" class="table table-bordered table-hover">
                
                <center> 
                <font size="8"  color="black"><?php global $SYSTEM_NAME; echo htmlspecialchars($SYSTEM_NAME, ENT_QUOTES, 'UTF-8'); ?></font>
                 </center>
                <thead>
                <th >الرقم</th>
                <th>اسم المورد</th>
                <th>الفاتورة</th>
                <th>حركة المال</th>
                <th>ملحوظه</th>
                <th>تاريخ سحب البضاعة</th>
                <th>تاريخ السداد</th>
                </thead>
                <tbody>
                 
                  <?php
                  
				//where `active` = '1'
                  
                $sqltoshow = "SELECT `id`, `manfname`, `manfamount`, `inorout`,`note`, date(`manfdate`) as manfdate , date(manfdate2nd) as manfdate2nd, `active`, `user_namel`, `timedofa` FROM `manfacdelaypayment`  $where order by `manfdate`";
                  $resultproudact = mysqli_query($link, $sqltoshow);
                  $countx = 1;
                  $totalofwanted = 0;
                  $totalofpayed  = 0;
                  $totalofreming = 0;
                  $total23 = 0;
                  $total12 = 0;
                  while ($rowproduct   = mysqli_fetch_array($resultproudact))
                  {
                    $manamount  = $rowproduct['manfamount'];
                    $maninorout = $rowproduct['inorout'];
                    $mandate    = $rowproduct['manfdate']; 
                    $mandate2nd    = $rowproduct['manfdate2nd']; 
                    list($manvaryear, $manvarmonth, $manvarday) = explode("-", $mandate); 
                  
                    $manactive  = $rowproduct['active'];
                    $manid      = $rowproduct['id'];
                    $manfname   = $rowproduct['manfname'];
                    $mannote   = $rowproduct['note'];

                    if ($maninorout == '12')
                    {
                      //what's been payed
                    $totalofremeing    = gettotalofwanted($manfname);
                    
                    $totalofpayed +=$totalofremeing;
                    $total12 +=$manamount;
                    }
                    //total of cash wanted
                    if ($maninorout == '23')
                    {
                      $total23 +=$manamount;
                    $reming            = gettotalofpayed($manfname);
                    
                    $totalofwanted +=$reming;
                    }
                      // one - the other one to get whats left
                    
                    
           //naminginorout()

						?>
                  <tr>
                    <td width="1%"><?php echo $countx;?>.</td>
                    <td ><?php echo $manfname;?></td>
                    <td ><?php echo number_format($manamount,0);?></td>
                    <td><?php echo naminginoroutman($maninorout);?></td>
                    <td><?php echo $mannote;?></td>
                    <td><?php echo $mandate;?></td>
                    <td><?php echo $mandate2nd;?></td>
                   
							<?php
							$countx += 1;
							}
                         ?>   
                          
               </tbody>
               
              </table>
        
         <table id="example2" class="table table-bordered table-hover">
           <tr>
              <td colspan = '2'>اجمالي المطلوب</td>
             
							<td><?php echo number_format($total23,0);?></td>
               <td>اجمالي السداد</td>
							<td><?php echo number_format($total12,0);?></td>
							<td>المتبقي</td>
              <?php 
             $totalofreming = $totalofpayed - $totalofwanted  ;
                    
             ?>
              <td><?php echo number_format($total23-$total12,0);?></td>
              
                  </tr>
           </table>
			 <div class="box-footer">
                
              </div>
            </div>
        
          </div>
       
              </div>
            
        </div>
        <!-- /.box-body -->
       
        <!-- /.box-footer-->
      </div>
      <!-- /.box -->
<button type="submit" onclick="printDiv('printableArea')" class="btn btn-default">طباعة</button>
               
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <?php
  ShowFoot();
  ?>
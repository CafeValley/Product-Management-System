<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php"; 

ShowHead("صفحة الاستعلمات ");
$currentpage = "adminstarterpage.php";
?>

  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('-','-');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
   <?php 
    rightsidebarnaming("صفحة الاستعلمات","الاستعلمات");
    ?>
    <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        
     
        <!-- /.box-body -->
       
        <!-- /.box-footer-->

      <div class="row">
        <div class="col-xs-12">
          
        
          <div class="row">
                        

        <div class="col-xs-12">
          
          <div class="box">
                 
            <div class="box-header">
              <h3 class="box-title">الحد الادني للمنتج</h3>

              <div class="box-tools">
                <div class="input-group input-group-sm" style="width: 150px;">
                </div>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive no-padding">
              <table class="table table-hover">
                <tr>
                <th>الرقم</th>
                      <th>اسم المنتج</th>
                      <th>صنف المنتج</th>
                      <th>الكميه الحاليه</th>
                      <th>الحدد الادنى</th>
                      <th>الحاله</th>
                </tr>
               
                  <?php
                
                  $sqltoshowquanilimit = "SELECT `id`, `idprod`, `limitnumber`, `cataid`, `timedofa` FROM `productquantitlimit` ";
                  $resultfromsquanilimit = mysqli_query($link,$sqltoshowquanilimit);
                  $countx   = 1;
                  
                  while ($rowquanilimit  = mysqli_fetch_array($resultfromsquanilimit))
                  {
                    $idprod        = $rowquanilimit['idprod'];
                    $idcata        = $rowquanilimit['cataid'];
                    $idlimitnumber =  $rowquanilimit['limitnumber'];

                    $sqlstorequn   = "SELECT `id`, `idprod`, `numberin`, `cataid`, `user_namel`, `timedofa` FROM `productquantit` WHERE `idprod` = '$idprod' and `cataid` = '$idcata' ";
                    $resuttorequn    = mysqli_query($link,$sqlstorequn);    
                    $rowstorequan    = mysqli_fetch_array($resuttorequn);
                    $whatsinthestore = $rowstorequan['numberin'];

                    if ($idlimitnumber == -1)
                    {
                      echo " ";
                    }
                      else 
                      {
                      if ( $idlimitnumber >= $whatsinthestore )
                      {
                    echo "<tr>";
                    echo "<td>".$countx."</td>";
                    $countx++;
                    echo "<td>".getproductnamefromid($idprod)."</td>";
                    echo "<td>".catafromidtoname($idcata)."</td>";
                    echo "<td>".$whatsinthestore."</td>";
                    echo "<td>".$idlimitnumber."</td>";
                    echo " <td><span class='label label-danger'>الحد</span></td>";
                    echo " </tr>";
                    
                      }
                    }
                  }
                if ($countx == 1)
                      echo "لا يوجد اليوم";
                    ?> 
              </table>
            </div>
            <!-- /.box-body -->
          </div>
           <div class="row">
                        

        <div class="col-xs-12">
          
          <div class="box">
                 
           
            <!-- /.box-header -->
           
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
      </div>
      </div>
    
      <!-- /.box -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <?php
  ShowFoot();
  ?>

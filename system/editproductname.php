<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";
?>

<?php 

ShowHead("تغير المنتجات");

?>

  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
   <?php supersidebar('proname','edit');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        صفحة المنتجات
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
           <form class="form-horizontal" action = "editproductname.php" method = "POST">
              <div class="box-body">
  
			   <div class="box">
			     
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example2" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>الرقم</th>
                  <th>اسم المنتج</th>
                  <th>صنف المنتج</th>
                </tr>
                </thead>
                <tbody>
				<?php
				if (isset($_POST['E']))
				{
					//print_r($_POST);
					$idproduct      = $_POST['idproduct'];
          $productnamevar = $_POST ['productnamevar'];
          $postedcataid = $_POST ['cataid'];
          mysqli_query($link,"UPDATE `productprice` SET `cataid`='$postedcataid' WHERE `idprod` = '$idproduct'");
          mysqli_query($link,"UPDATE `productquantit` SET `cataid`='$postedcataid' WHERE `idprod` = '$idproduct'");
          $querytoupdate = "UPDATE `productname` SET `pname` ='$productnamevar' WHERE `id`='$idproduct'  ";
          mysqli_query($link,$querytoupdate);
					messagedisplaying('تم تعديل البيانات بنجاح',3);
				}
                  $resultproudact = mysqli_query($link, "SELECT * FROM `productname` order by `pname` ");
                  $countx = 0;
                  while ($rowproduct   = mysqli_fetch_array($resultproudact))
                  {
                    $countx += 1;
                    $idproduct       = $rowproduct['id'];
                    $productnamevar  = $rowproduct  ['pname'];
                    $resultproudactcata = mysqli_query($link, "SELECT  `cataid` FROM `productprice` where `idprod` = '$idproduct'");
                    $rowproductcata   = mysqli_fetch_array($resultproudactcata);
                    $cataidhere       = $rowproductcata['cataid'];
                    $cname = catafromidtoname($cataidhere);
                  ?>
                  <form action = "editproductname.php" method = "POST">
                    <tr>
                      <input name = "idproduct" type = "hidden" value = "<?php echo $idproduct;?>">
                      <td><?php echo $countx;?>.</td>

                        <td> <input type="text" name = "productnamevar" value = "<?php echo $productnamevar;?>" class="form-control"> </td>
                        <td> <?php listofcata($cataidhere);?> </td>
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
                </div>
             </div>
             
             </div>
        </div>
        </section>
      </div>
    <?php
    ShowFoot();
    ?>
 
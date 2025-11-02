<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php"; 
$currentpage = "priceprouductsells.php";

ShowHead("معرفة السعر");


?>

  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <!-- here is the  -->
  <?php supersidebar('prosells','knowprice');?>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
   <section class="content-header">
      <h1>
     صفحة المبيعات
        <small>معرفة السعر</small>
      </h1>
    </section>
	
    <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
         

          
        </div>
        <div class="box-body">
           
              <div class="box-body">
  
			   <div class="box">
	<?php 
        
        
        if (isset($_POST['proudctnameboxselect']))
        {
          $nameofpro = $_POST['proudctnameboxselect'];
          $idprod = namefromnametoid($nameofpro);
          $where = "where `idprod`= $idprod  and `active` = 1 ";
        }
        else 

          $where = " ";
        
        ?>
<form method = 'POST' action = "priceprouductsells.php">
        <div class="form-group">

                       
       <div class="col-sm-10">
       
         <input name="proudctnameboxselect" type="text" value = "<?php if (isset($_POST['proudctnameboxselect'])){
			 echo $_POST['proudctnameboxselect'];
			 } ?>" list="cars" class="form-control"/>
<button name = "upone" type="submit" class="btn btn-info pull-right">بحث</button>

         <?php listofpronamebox(); ?>
         
       </div>
          
       <label for="inputPassword3" class="col-sm-2 control-label">صف المنتج</label>
  
  </div>
  
               
  </form>
            <!-- /.box-header -->
            <div class="box-body">
             
				
				<?php
				

  
				
				if (isset($_POST['upone']))
				{
				
				?>
				<form action = "priceprouductsells.php" method = "POST">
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
				 $sqlin = "SELECT `id`, `idprod`, `pricein`, `pricetobesold`, `active`, `cataid`, `user_namel`, `timedofa` FROM `productprice` $where  ";
				 $resultproudact = mysqli_query($link, $sqlin);
                 $countx = 1;
				 
                    while ($rowproudact   = mysqli_fetch_array($resultproudact))
                    {
						$priceid = $rowproudact['id'];
						$proudactid = $rowproudact['idprod'];
						$pricesoldvar = $rowproudact['pricetobesold'];
						$priceinvar   = $rowproudact['pricein'];
						$cataid       = $rowproudact['cataid'];
						//here to get the price and the quanit from the other talbes
						//using the id 
						
					
						//to set the variables
						

						$categoryvar = catafromidtoname($cataid);						
						$proudactName = getproductnamefromid($proudactid);
						
						
						?>
						
                        <tr>
						<input name = "cataid"     type = "hidden" value = "<?php echo $cataid;?>" />		
						<input name = "proudctnameboxselect" type = "hidden" value = "<?php echo $_POST['proudctnameboxselect'];?>" />
                            
							<td><?php echo $countx;?>.</td>
							<td><?php echo $proudactName;?></td>
							
							<td> <input type="text" name="pin<?php echo $proudactid; ?>"  value = "<?php echo $priceinvar;?>" class="form-control"> </td>
							<td> <input type="text" name="psold<?php echo $proudactid; ?>" value = "<?php echo $pricesoldvar;?>" class="form-control"> </td>
              
							 <td><?php echo $categoryvar;?></td>
						
                            
							</tr>
							
							
							<?php
							$countx += 1;
							}
							
							?>
							<tr>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							
							</tr>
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
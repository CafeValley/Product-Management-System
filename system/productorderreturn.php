<?php
require_once "config.php";
require_once "funcconstatic.php";
require_once "checkiffromup.php";

?>

<?php

ShowHead("مردود الطلبات");

?>

<!-- =============================================== -->

<!-- Left side column. contains the sidebar -->
<!-- here is the  -->
<?php supersidebar('prosells', 'orderreturn'); ?>

<!-- =============================================== -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			صفحة الطلبات
			<small>بيانات</small>
		</h1>

	</section>

	<!-- Main content -->
	<section class="content">


		<!-- Default box -->
		<div class="box">
			<div class="box-header with-border">



			</div>
			<div class="box-body">
				<form class="form-horizontal" action="productorderreturn.php" method="POST">
					<div id="printableArea" class="box-body" style="font-family:'Droid Arabic Naskh', serif;">

						<?php
						if (isset($_GET['RID'])) {
							messagedisplaying('تم ادخال البيانات بنجاج', 4);
						}
						?>
						<div class="form-group">
							<div class="col-sm-10">
								<input type="text" value="<?php
															if (isset($_GET['ordernofromdb'])) {
																$_POST['orderno'] = $_GET['ordernofromdb'];
																$_POST['getwhatsin'] = "tree";
															}
															if (isset($_POST['orderno'])) {
																$orderfromform = $_POST['orderno'];
																echo $orderfromform;
															}
															?>" name="orderno" class="form-control" id="inputEmail3" placeholder="رقم الطلب">
							</div>
							<label for="orderno" class="col-sm-2 control-label">رقم الطلب</label>

						</div>


						<?php
						if (isset($_POST['gotback'])) {
							$resutlfromtemptoper = mysqli_query($link, "SELECT `id`, `idprod`, `cataid`, `pricesold`, `quntity` FROM `productsells` where `orderno` = '$orderfromform' ");
							while ($rowfromtemptoper   = mysqli_fetch_array($resutlfromtemptoper)) {
								$productid    = $rowfromtemptoper['idprod'];
								$cataid       = $rowfromtemptoper['cataid'];
								$quantity     = $rowfromtemptoper['quntity'];
								updatequantityfromids($productid, $cataid, "+", $quantity);
							}

							$sqltodeleteaccountp = "DELETE FROM `accountp` WHERE `orderno` = '$orderfromform' ";
							$sqltodeleteorderorder = "DELETE FROM `orderdisanddate` WHERE `orderid` = '$orderfromform' ";
							$sqltodeleteordesells  = "DELETE FROM `productsells` WHERE `orderno` = '$orderfromform'";
							$sqltodeleteordecustomer  = "DELETE FROM `customerdelaypayment` WHERE `orderno`= '$orderfromform'";

							mysqli_query($link, $sqltodeleteaccountp);
							mysqli_query($link, $sqltodeleteorderorder);
							mysqli_query($link, $sqltodeleteordesells);
							mysqli_query($link, $sqltodeleteordecustomer);
							ordersubing();
						}
						if (isset($_POST['getwhatsin'])) {
							$SqlforName = "SELECT `idprod`, `cataid`, `pricesold`, `quntity`, `orderno` FROM `productsells` WHERE `orderno` =  '$orderfromform'";
							$resultTName = mysqli_query($link, $SqlforName);
							$row_cnt = mysqli_num_rows($resultTName);
						?>
							<table class="table table-bordered table-striped">

								<center>
										<font size="7" color="black"><?php global $SYSTEM_NAME; echo htmlspecialchars($SYSTEM_NAME, ENT_QUOTES, 'UTF-8'); ?></font>
								</center>
								<thead>
									<tr>
										<?php
										if ($row_cnt == 0) {
										?>
											<th>رقم الطلب</th>
											<th>تاريخ</th>
										<?php
										} else {
										?>
											<th>اسم العميل</th>
											<th>اسم المنتج</th>
											<th>صنف المنتج</th>
											<th>السعر</th>

											<th>الكمية</th>
											<th>الاجمالي </th>
											<th>التاريخ</th>
											<th>تخفيض</th>

										<?php
										}  ?>

									</tr>
								</thead>
								<tbody>
									<?php

									while ($rowName = mysqli_fetch_assoc($resultTName)) {
										//ShowinaLineArray($rowName);
										$productid    = $rowName['idprod'];
										$cataid       = $rowName['cataid'];
										$pricesold    = $rowName['pricesold'];
										$quantity     = $rowName['quntity'];


										echo "<tr>";
										echo "<td>" . getcutomerfromorderid($orderfromform) . "</td>";
										echo "<td>" . getproductnamefromid($productid) . "</td>";
										echo "<td>" . catafromidtoname($cataid) . "</td>";
										echo "<td>" . $pricesold . "</td>";

										echo "<td>" . $quantity . "</td>";
										echo "<td>" . $quantity * $pricesold . "</td>";
										echo "<td>" . getdatefromorderid($orderfromform) . "</td>";
										echo "<td>" . getdiscountfromorderid($orderfromform) . " %</td>";

										echo "</tr>";
									}
									if ($row_cnt == 0) {
										echo "جاري عرض جميع الطلبات مع التاريخ";

										$Sqlforallorders = "SELECT `orderno` FROM `productsells` group by `orderno`";
										$resultforallorders = mysqli_query($link, $Sqlforallorders);
										while ($rowforallorders = mysqli_fetch_assoc($resultforallorders)) {
											$ordernofromdb = $rowforallorders['orderno'];

											//ShowinaLineArray($rowName);

											echo "<tr>";
											echo "<td>";
									?>
											<a href="productorderreturn.php?ordernofromdb= <?php echo $ordernofromdb; ?>"><?php echo $ordernofromdb; ?></a>
									<?php
											echo "</td>";

											echo "<td>" . getdatefromorderid($ordernofromdb) . "</td>";
											echo "</tr>";
										}
									}

									?>
								</tbody>
							</table>
						<?php
						}
						?>


					</div>
					<!-- /.box-body -->
					<div class="box-footer">
						<button name="gotback" type="submit" class="btn btn-danger">مردود</button>
						<button name="getwhatsin" type="submit" class="btn btn-info pull-right">استرجاع بيانات الطلب</button>
					</div>
					<?php
					if (isset($row_cnt)) {
						if ($row_cnt != 0) {
							echo "فاتوره ل";
							echo "<strong>" . getcutomerfromorderid($orderfromform) . "</strong>";
							echo " ";
							echo "بتخفيض ";
							echo "<strong>" . getdiscountfromorderid($orderfromform) . "%</strong>";
							echo " ";
							echo "بتاربخ ";
							echo " ";
							echo getdatefromorderid($orderfromform);
							echo " ";
							echo "باجمالي";
							echo " ";
							echo "<strong>" . gettotaloforder($orderfromform) . "</strong>";
						}
					}
					?>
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
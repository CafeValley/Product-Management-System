<?php
require_once "config.php";
require_once "funcconstatic.php";
require_once "checkiffromup.php";
?>
<?php

ShowHead("طلبات");

?>

<!-- =============================================== -->

<!-- Left side column. contains the sidebar -->
<!-- here is the  -->
<?php supersidebar('prosells', 'order'); ?>

<!-- =============================================== -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<?php
	rightsidebarnaming(" صفحه طلبات", "بيانات");
	?>

	<!-- Main content -->
	<section class="content">


		<!-- Default box -->
		<div class="box">
			<div class="box-header with-border">



			</div>
			<div class="box-body">
				<form class="form-horizontal" action="productorder.php" method="POST">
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

					<div id="printableArea" class="box-body" style="font-family:'Droid Arabic Naskh', serif;">

						<?php
						if (isset($_GET['RID'])) {
							messagedisplaying('تم ادخال البيانات بنجاج', 4);
						}
						?>


						<?php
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
											<th>التخفيض</th>
											<th>اسم العميل</th>

										<?php
										} else {
										?>
											<th>اسم المنتج</th>
											<th>صنف المنتج</th>
											<th>السعر</th>
											<th>الكمية</th>
											<th>الاجمالي </th>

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
										echo "<th>" . getproductnamefromid($productid) . "</th>";
										echo "<th>" . catafromidtoname($cataid) . "</th>";
										echo "<th>" . $pricesold . "</th>";
										echo "<th>" . $quantity . "</th>";
										echo "<th>" . arabic_w2e($quantity * $pricesold) . "</th>";
										echo "</tr>";
									}
									if ($row_cnt != 0) {
										echo "<center>";
										echo "رقم الطلب";
										echo " ";
										echo "<strong>";
										echo arabic_w2e($orderfromform);
										echo "</strong>";
										echo " ";
										echo "فاتوره ل/";
										echo "<strong>" . getcutomerfromorderid($orderfromform) . "</strong>";
										echo " ";
										echo "بتاربخ /";
										echo " ";
										echo "<strong>" . getdatefromorderid($orderfromform) . "</strong>";
										echo " ";
										echo "</center>";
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
											<a href="productorder.php?ordernofromdb= <?php echo $ordernofromdb; ?>"><?php echo arabic_w2e($ordernofromdb); ?></a>
									<?php
											echo "</td>";

											echo "<td>" . getdatefromorderid($ordernofromdb) . "</td>";
											echo "<td>" . getdiscountfromorderid($ordernofromdb) . "%</td>";
											echo "<td>" . getcutomerfromorderid($ordernofromdb) . "</td>";
											echo "</tr>";
										}
									}

									?>
								</tbody>

							<?php
							//gettotaloforderwithoutdiscount();
							if ($row_cnt != 0) {
								echo "<tr>";
								echo "<th>";
								echo "اجمالي";
								echo "</th>";
								echo "<th></th>";
								echo "<th>" . gettotaloforderwithoutdiscount($orderfromform) . "</th>";
								echo "<th></th>";
								echo "<th>" . arabic_w2e(gettotaloforderwithoutdiscount($orderfromform)) . "</th>";
								echo "</tr>";


								echo "<tr>";
								echo "<th>";
								echo "تخفيض";
								echo "</th>";
								echo "<th></th>";
								echo "<th>" . getdiscountfromorderid($orderfromform) . "%</th>";
								echo "<th></th>";
								echo "<th>" . arabic_w2e(getdiscountfromorderid($orderfromform)) . "%</th>";
								echo "</tr>";
								echo "<tr>";
								echo "<th>";
								echo "<strong> اجمالي الفاتوره";
								echo "</th>";
								echo "<th></th>";
								echo "<th>" . gettotaloforder($orderfromform) . "</th>";
								echo "<th></th>";

								echo "<th>" . arabic_w2e(gettotaloforder($orderfromform)) . "</th>";
								echo "</tr>";
							}
						}
							?>
							</table>
					</div>
					<!-- /.box-body -->
					<div class="box-footer">
						<button type="submit" onclick="printDiv('printableArea')" class="btn btn-default">طباعة</button>
						<button name="getwhatsin" type="submit" class="btn btn-info pull-right">استرجاع بيانات الطلب</button>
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
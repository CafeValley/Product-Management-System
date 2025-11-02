<?php 
require_once "config.php"; 
require_once "solotheconnection.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php"; 
ShowHead("الصفحة الرئيسية");
$currentpage = "info.php";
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
    rightsidebarnaming(" الصفحه الرئيسية","معلومات");
    ?>
    <!-- Main content -->
    <section class="content">

	
      <!-- Default box -->
      <div class="box">
     
          
          <center> 
                <font size="6"  color="black">  مرحبآ بك   </font> 
				<br></br>
                <font size="5"  color="black">  <?php global $SYSTEM_NAME; echo htmlspecialchars($SYSTEM_NAME, ENT_QUOTES, 'UTF-8'); ?> </font> 
                 </center>
          <div class="row">
                        

    
      <!-- /.box -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <?php
  ShowFoot();
  ?>

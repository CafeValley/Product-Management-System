<?php 
require_once "config.php"; 
require_once "funcconstatic.php"; 
require_once "checkiffromup.php";



			
			
			//  $sqlgetsum = "SELECT sum(accountamount) as sum FROM `accountp` WHERE `accountroot` = 'مبيعات' and date(accountdate) < '2020-01-01' and orderno is not NULL ";
		//	$resultgetsum  = mysqli_query($link, $sqlgetsum);
      //     $rowgetsum     = mysqli_fetch_array($resultgetsum);
	//	  $TotalofYear= $rowgetsum['sum'];
		//profits
		//$endofyear    = date('Y-12-t');
		//$endofyear    = "2019-12-31";
		//2020-01-01 start of current year
		
		/* this to store all the last year gains */

		 // $Sqlinside = "INSERT INTO `accountp`( `accountname`, `accountroot`, `method`, `accountdesc`, `accountamount`, `inorout`, `accountdate`,`user_namel`,`timedofa`) VALUES ('2019','profits','كاش','','$TotalofYear','12','$endofyear','System',now())";
		//mysqli_query($link,$Sqlinside);
		
		 /*
		echo "<br>";
		 echo $sqlkill = "SELECT `id`, `accountname`, `accountroot`, `method`, `accountdesc`, `accountamount`, `inorout`, `accountdate`, `orderno`, `user_namel`, `timedofa` FROM `accountp` WHERE `accountroot` = 'مبيعات' and date(accountdate) < '2020-01-01' and orderno is not NULL ";
		$resultkill  = mysqli_query($link, $sqlkill);
           while ($rowkill     = mysqli_fetch_array($resultkill))
		   {
			    echo "<br>";
			    $order = $rowkill['orderno'];
			   
			   //// 
			    mysqli_query($link,"DELETE FROM `productsells` WHERE `orderno` = $order");
			 
			    mysqli_query($link,"DELETE FROM `orderdisanddate` WHERE `orderid` = $order");
			    mysqli_query($link,"DELETE FROM `accountp` WHERE `accountroot` = 'مبيعات' and date(accountdate) < '2020-01-01' and  orderno = $order");
			 
			 
			   
			   }
			   */
			   //those are the order no's from which we need cash from them
 
/*
 SELECT orderno FROM `customerdelaypayment` WHERE `active` = 1 and `accountdate` < '2020-01-01 00:00:00' AND `orderno` IN (SELECT `orderid` FROM `orderdisanddate` WHERE `orderdate` < '2020-01-01 00:00:00') ORDER BY `accountname` ASC 


$sqlgetsum = "  SELECT `id`, `accountname`, `accountamount`, `inorout`, `accountdate`, `orderno`, `typepayment`, `active`, `user_namel`, `timedofa` FROM `customerdelaypayment` WHERE active = 1 and`accountdate` < '2020-01-01 00:00:00' ORDER BY `accountname` ASC 
";
			$resultgetsum  = mysqli_query($link, $sqlgetsum);
         while($rowgetsum     = mysqli_fetch_array($resultgetsum))
		 {
			 echo "<br>";
			 
			 echo $rowgetsum['accountname'];
			 echo $rowgetsum['inorout'];
			 echo $rowgetsum['accountamount'];
		 }
*/		 
		
        $sqlordersql = "SELECT `orderid` FROM `orderdisanddate` WHERE date(`orderdate`) < '2020-01-01 00:00:00' ";
        $resultordersql = mysqli_query($link,$sqlordersql);
        $wheretest ="orderno in (";
        $coma = 0;
        while ($rowordersql   = mysqli_fetch_array($resultordersql))
        {
          if ($coma != 0)
          {
            $wheretest = $wheretest." , ";
          }
          $ordersetin = $rowordersql['orderid'];
          $wheretest = $wheretest."$ordersetin";
          $coma++;
        }
        $wheretest = $wheretest.") ";

        //$beforeorderno;
        //$afterorderno;
		$where = " where $wheretest";
          
        
        ?>
    
        <div class="box-body">
          <div id="printableArea" class="box-body" style="font-family:'Droid Arabic Naskh', serif;">
            <div class="box-body">
				 <!-- /.box-header -->
              <div class="box-body">
                <table id="example2" class="table table-bordered table-hover">

                  <tbody>
                    <?php
                 $sqltoshowreport = "SELECT `id`, `idprod`, `cataid`, `pricesold`, `quntity`, `orderno` FROM `productsells` $where ";
                  $resultfromssqlreport = mysqli_query($link,$sqltoshowreport);
                  $countx   = 1;
                  $total = 0;
                  $total23 = 0;
                  $total12 = 0;
                  while ($rowfromsqlreport   = mysqli_fetch_array($resultfromssqlreport))
                  {
                    $idp       = $rowfromsqlreport['idprod'];
                    $pname     = getproductnamefromid($idp);
                    $cataid    = $rowfromsqlreport['cataid'];
                    $cataname  = catafromidtoname($cataid);
                    $pricesold = $rowfromsqlreport['pricesold'];
                    $quntity   = $rowfromsqlreport['quntity'];
                    $orderno   = $rowfromsqlreport['orderno'];
                    $oldboughtprice = getboughtprice($pricesold,$idp,$cataid);
                    $prfitorlost = $pricesold-$oldboughtprice;
                    echo "<tr>";
                    echo "<td>".$countx."</td>";
                    $countx++;
                    echo "<td>".$pname."</td>";
                    echo "<td>".$cataname."</td>";
                    echo "<td>".$quntity."</td>";
                    echo "<td>".$prfitorlost."</td>";
                    echo "<td>".number_format($prfitorlost*$quntity,0)."</td>";
                    echo "<td>".getdatefromorderid($orderno)."</td>";
                  $total+=$prfitorlost*$quntity;
                  }
                   $sqltogettheereportin = "SELECT `id`, `accountname`, `accountroot`, `method`, `accountdesc`, `accountamount`,  `inorout`, date(accountdate) as accountdate, `user_namel`, `timedofa` FROM `accountp` where  `accountroot` = 'profits'  order by accountname";
                  $resultfromssqlreportin = mysqli_query($link,$sqltogettheereportin);
                  while ($rowproduct   = mysqli_fetch_array($resultfromssqlreportin))
                    {
                      $idvar            = $rowproduct['id'];
                      $accountnamevar   = $rowproduct['accountname'];
                      $accountrootvar   = $rowproduct['accountroot'];
                      $methodvar        = $rowproduct['method'];
                      $accountdescvar   = $rowproduct['accountdesc'];
                      $accountamountvar = $rowproduct['accountamount'];
                      $inoroutvar       = $rowproduct['inorout'];
                      $accountdatevar   = $rowproduct['accountdate'];
                      list($accountdatevaryear, $accountdatevarmonth, $accountdatevarday) = explode("-", $accountdatevar);


                    echo "<tr>";
                    echo "<td>".$countx."</td>";
                    $countx++;
                    echo "<td>".$accountnamevar."</td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    if ($inoroutvar == '23')
                    {
                      $total23 += $accountamountvar;
                      echo "<td> - </td>";
                    }
                    if ($inoroutvar == '12')
                    {
                      $total12 += $accountamountvar;
                        echo "<td> + </td>";
                    }

                    echo "<td>".number_format($accountamountvar,0)."</td>";
                    echo "<td>".$accountdatevar."</td>";
}
                    ?>
              <tr>
              <td>اجمالي</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
						<td><strong><?php echo number_format($total,0);?></strong></td>

               </tr>
               <tr><td>الاجمالي بعد</td>
                 <td></td>
                 <td></td>
                 <td></td>
                 <td></td>
                 <?php $totalafterde = $total + $total12 - $total23; ?>
                 <td><strong><?php echo number_format($totalafterde,0);?></strong></td>
				 
				 
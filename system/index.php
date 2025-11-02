<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <title>حلفاوي</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">

    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link href="css/bootstrap-responsive.min.css" rel="stylesheet" type="text/css"/>

    <link href="css/font-awesome.css" rel="stylesheet">
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600" rel="stylesheet">

    <link rel="stylesheet" href="bootstrap/css/arb.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap/css/signin.css">

</head>

<body>

<div class="navbar navbar-fixed-top">

    <div class="navbar-inner">

        <div class="container">

            <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </a>

            
            
        </div> <!-- /container -->

    </div> <!-- /navbar-inner -->

</div> <!-- /navbar -->

<div style="font-family:'Droid Arabic Naskh', serif;"   class="account-container">

    <div class="content clearfix">

        <form action="checklogin.php" method="post">
<center>
  <h2>
  <font color='	#33d7ff'>
  نظام 
  <a href = "ourlockfailsafe.php"> -</a>
  مبيعات
    </font>
</h2>
    </center>    
            <h1>نافذة الدخول</h1>
            <div class="login-fields">

                <p>الرجاء ادخال بيانات الدخول</p>
                <div class="field">
                    <label for="username">اسم المستخدم</label>
                    <input type="text" id="fusername" name="fusername" value="" placeholder="اسم المستخدم"
                           class="login username-field"/>
                </div> <!-- /field -->

                <div class="field">
                    <label for="password">كلمة المرور:</label>
                    <input type="password" id="fpassword" name="fpassword" value="" placeholder="كلمة المرور"
                           class="login password-field"/>
                </div> <!-- /password -->

            </div> <!-- /login-fields -->

            <div class="login-actions">

                <button class="button btn btn-success btn-large">دخول</button>

            </div> <!-- .actions -->
        </form>

        <?php
        if (isset($_GET['TT']))
        {
            echo "<p style='color:#ff0517'>خطاء : اسم المستخدم او كلمة المرور خاطئه </p>";
        }
        if (isset($_GET['var']))
        {
            echo "<p style='color:#6390ff'>الرجاء اتباع الارشادات الطبيعية</p>";
        }
        if (isset($_GET['lock']))
        {
            echo "<p style='color:#49ffb1'>Error : User Was Locked , Ask admin to unlock</p>";
        }
        if (isset($_GET['TimeChanged']))
        {
            echo "<p style='color:#3aff21'>Error : Sorry the clock doesn't have the right time , please Fix it.</p>";
        }
        if (isset($_GET['SystemLock']))
        {
            echo "<p style='color:#ff7488'>Error : System it's lock , contact Admin please .</p>";
        }
        if (isset($_GET['Failtwotimes']))
        {
            echo "<p style='color:#d014ff'>Error : System Shutdown now , contact System Admin Now.</p>";
        }
        if (isset($_GET['AllGood']))
        {
            echo "<p style='color:#faff5e'>Try: To login now , all good.</p>";
        }
        
        ?>
    </div> <!-- /content -->
</div> <!-- /account-container -->
<div class="login-extra">
    <!--a href="#">Reset Password</a>< -->
</div> <!-- /login-extra -->


<script src="js/jquery-1.7.2.min.js"></script>
<script src="js/bootstrap.js"></script>

<script src="js/signin.js"></script>

</body>

</html>

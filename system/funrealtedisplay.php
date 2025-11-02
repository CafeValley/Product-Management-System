<?php
/*
 <input type="button" class="btn btn-primary" onclick="printDiv('printableArea')" value="#"/>         
 <div id="printableArea" class="grid_12">
 HERE WHAT YOU WANT TO PRINT
 </div>
*/
?>
<script>
    function printDiv(divName) {
        
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
    
</script>

<?php

function ShowinaLine($what)
{
    echo "<br>";
    echo $what;
    echo "<br>";
}
function ShowinaLineArray($what)
{
    echo "<br>";
    print_r($what);
    echo "<br>";
}
?>

<style>
    @import "assets/css/bootstrap.css" print;
    @import "assets/css/arb.css" print;


    .alert-custom0 {
        background-color: #c21bd5;
        color: #fff;
    }

    .alert-custom1 {
        background-color: #d5d042;
        color: #fff;
    }

    .alert-custom2 {
        background-color: #d51363;
        color: #fff;
    }

    .alert-custom3 {
        background-color: #210ed5;
        color: #fff;
    }

    .alert-custom4 {
        background-color: #26d5be;
        color: #fff;
    }

    .alert-custom5 {
        background-color: #c8d594;
        color: #fff;
    }

    .alert-custom6 {
        background-color: #e48e58;
        color: #fff;
    }

    .alert-custom7 {
        background-color: #635b5b;
        color: #fff;
    }

    .alert-custom8 {
        background-color: #000000;
        color: #fff;
    }

    .alert-custom9 {
        background-color: #7b15ff;
        color: #fff;
    }

    .alert-custom10 {
        background-color: #b4ff76;
        color: #fff;
    }
</style>
<?php
/*
in this block , to helping using 
a cool display of messages. 
types
1-> danger , red
2-> info ,light blue
3-> warning , yellow 
4-> success , green 
5->  , purple
6-> , yellow dark
7->, between purple-red
8-> , blue screm
9-> , blue white
10->  , beg yellow
11->  , orgran
12->  , darkish
13->  , black
14->  , hard purple
15->  , leaon

*/
function messagedisplaying($message, $type)
{
    switch ($type) {
        case 1: {
?>
                <!-- RED-->
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
            <?php
            }
            break;
        case 2: {
            ?>

                <!-- Light BLUE-->
                <div class="alert alert-info alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
            <?php
            }
            break;
        case 3: {
            ?>

                <!-- yellow-->
                <div class="alert alert-warning alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
            <?php
            }
            break;
        case 4: {
            ?>

                <!-- Green-->
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>

            <?php
            }
            break;

        case 5: {
            ?>
                <!-- purple-->
                <div class="alert alert-custom0 alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
            <?php
            }
            break;
        case 6: {
            ?>
                <!-- yellow dark-->
                <div class="alert alert-custom1 alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
            <?php
            }
            break;
        case 7: {
            ?>
                <!-- between purple-red-->
                <div class="alert alert-custom2 alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
            <?php
            }
            break;
        case 8: {

            ?>
                <!-- blue screm-->
                <div class="alert alert-custom3 alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
            <?php
            }
            break;
        case 9: {
            ?>
                <!-- blue white-->
                <div class="alert alert-custom4 alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
            <?php
            }
            break;
        case 10: {
            ?>
                <!--  beg yellow-->
                <div class="alert alert-custom5 alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
            <?php
            }
            break;
        case 11: {
            ?>
                <!-- orgran -->
                <div class="alert alert-custom6 alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
            <?php
            }
            break;
        case 12: {
            ?>
                <!-- darkish-->
                <div class="alert alert-custom7 alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
            <?php
            }
            break;
        case 13: {
            ?>
                <!-- black -->
                <div class="alert alert-custom8 alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
            <?php
            }
            break;
        case 14: {
            ?>
                <!-- hard purple-->
                <div class="alert alert-custom9 alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
            <?php
            }
            break;
        case 15: {
            ?>
                <!-- leaon-->
                <div class="alert alert-custom10 alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $message; ?>
                </div>
    <?php
            }
            break;
    }
}

function rightsidebarnaming($name, $subname)
{
    ?>
    <section class="content-header">
        <h1>
            <?php echo $name; ?>
            <small><?php echo $subname; ?></small>
        </h1>


    </section>
<?php
}
function naminginorout($what)
{
    if ($what == 23)
        return ("سحب");
    //return("-");
    if ($what == 12)
        return ("ايداع");
    //return("+");
}
function naminginoroutman($what)
{
    if ($what == 23)
        return ("مطالب");
    //return("-");
    if ($what == 12)
        return ("سداد");
    //return("+");
}


function arabic_w2e($str)
{
    $arabic_eastern = array('٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩');
    $arabic_western = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
    return str_replace($arabic_western, $arabic_eastern, $str);
}
/**
 * Converts numbers from eastern to western Arabic numerals.
 *
 * @param  string $str Arbitrary text
 * @return string Text with eastern Arabic numerals converted into western Arabic numerals.
 */
function arabic_e2w($str)
{
    $arabic_eastern = array('٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩');
    $arabic_western = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
    return str_replace($arabic_eastern, $arabic_western, $str);
}
//testing 
//echo arabic_w2e("1234567890"); // Outputs: ١٢٣٤٥٦٧٨٩٠
//	echo arabic_e2w("١٢٣٤٥٦٧٨٩٠"); // Outputs: 1234567890


?>
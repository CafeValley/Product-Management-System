<?php

/**
 * @example truncate(-1.49999, 2); // returns -1.49
 * @example truncate(.49999, 3); // returns 0.499
 * @param float $val
 * @param int f
 * @return float
 */
function truncate($val, $f = "0")
{
    if (($p = strpos($val, '.')) !== false) {
        $val = floatval(substr($val, 0, $p + 1 + $f));
    }
    return $val;
}


function discountfromnametonumber($discountname)
{
    $discountvalue = "0%";
    switch ($discountname) {
        case "DisQuid":
            $discountvalue = "25%";
            break;
        case "DisHalf":
            $discountvalue = "50%";
            break;
        case "DisHeavy":
            $discountvalue = "90%";
            break;
        case "None":
            $discountvalue = "0%";
            break;
    }

    return ($discountvalue);


}

?>
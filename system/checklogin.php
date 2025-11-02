<?php
require_once "solotheconnection.php";
//check if the form has been submitted
//cleanup the variables
//prevent mysql
/*
to clear the past temp orders

*/
#needed for fixing long distince database fixes
$result = mysqli_query($link, "SHOW COLUMNS FROM `productsells` LIKE 'whodidthis'");
$exists = (mysqli_num_rows($result))?TRUE:FALSE;
if(!$exists)
{
    mysqli_query($link, "ALTER TABLE `productsells` ADD `whodidthis` VARCHAR(100) NOT NULL AFTER `orderno`;");

}
#needed for fixing long distince database fixes
$result = mysqli_query($link, "SHOW COLUMNS FROM `productsellstemp` LIKE 'whodidthis'");
$exists = (mysqli_num_rows($result))?TRUE:FALSE;
if(!$exists)
{

    mysqli_query($link, "ALTER TABLE `productsellstemp` ADD `whodidthis` VARCHAR(100) NOT NULL AFTER `customername`;");
}

#needed for fixing long distince database fixes
$result = mysqli_query($link, "SHOW COLUMNS FROM `members` LIKE 'ourlock'");
$exists = (mysqli_num_rows($result))?TRUE:FALSE;
if(!$exists)
{

    mysqli_query($link, "ALTER TABLE `members` ADD `ourlock` INT(1) NOT NULL DEFAULT '0' AFTER `M_last_login`;");
}


$username = isset($_POST['fusername']) ? trim($_POST['fusername']) : '';
$password = isset($_POST['fpassword']) ? (string)$_POST['fpassword'] : '';

// Look up the user by username
$stmt = mysqli_prepare($link, "SELECT M_id, M_name, M_password, M_type, ourlock FROM `members` WHERE `M_name` = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($res);

$authenticated = false;
if ($user && (int)$user['ourlock'] === 0) {
    $storedHash = $user['M_password'];
    if (is_string($storedHash) && strlen($storedHash) >= 60 && strpos($storedHash, '$2') === 0) {
        // bcrypt hash stored
        $authenticated = password_verify($password, $storedHash);
    } else {
        // legacy plaintext match (will be migrated later)
        $stmt2 = mysqli_prepare($link, "SELECT 1 FROM `members` WHERE `M_name` = ? AND `M_password` = ? AND ourlock = 0 LIMIT 1");
        mysqli_stmt_bind_param($stmt2, "ss", $username, $password);
        mysqli_stmt_execute($stmt2);
        $res2 = mysqli_stmt_get_result($stmt2);
        $authenticated = (bool)mysqli_fetch_row($res2);
    }
}

if ($authenticated) {
    session_regenerate_id(true);
    $_SESSION['suser_name'] = $user['M_name'];

    // delete last temp orders for this user
    $stmtDel = mysqli_prepare($link, "DELETE FROM `productsellstemp` WHERE `whodidthis` = ?");
    mysqli_stmt_bind_param($stmtDel, "s", $user['M_name']);
    mysqli_stmt_execute($stmtDel);

    // set user type
    switch ($user['M_type']) {
        case "SprAdmin":
            $_SESSION['utype'] = "SprAdmin";
            break;
        case "Admin":
            $_SESSION['utype'] = "Admin";
            break;
    }

    // update last login and lock account row
    $stmtUpd1 = mysqli_prepare($link, "UPDATE `members` SET `M_last_login` = NOW() WHERE `M_id` = ?");
    mysqli_stmt_bind_param($stmtUpd1, "i", $user['M_id']);
    mysqli_stmt_execute($stmtUpd1);

    $stmtUpd2 = mysqli_prepare($link, "UPDATE `members` SET `ourlock` = 1 WHERE `M_id` = ?");
    mysqli_stmt_bind_param($stmtUpd2, "i", $user['M_id']);
    mysqli_stmt_execute($stmtUpd2);

    header("location:info.php");
} else {
    $SGIDUS = 0;
    header("location:index.php?TT=" . $SGIDUS . "");
}

?>

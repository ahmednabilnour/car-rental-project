<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $con = mysqli_connect(
        "crossover.proxy.rlwy.net",        // HOST (Public)
        "root",                            // USER
        "XGKJflHEptogDpHHRTFFsXvAdKkPoiDr", // PASSWORD (صح)
        "railway",                         // DATABASE
        42380                               // PORT (Public)
    );

    mysqli_set_charset($con, "utf8mb4");

} catch (mysqli_sql_exception $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

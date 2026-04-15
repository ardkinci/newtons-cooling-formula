<?php

$Ts = 25; // Ambient temperature
$T0 = 36; // Initial temperature     
$T_son = 30; // Measured temperature
$k  = 0.1; // Hourly cooling constant

$division = ($T_son - $Ts) / ($T0 - $Ts);
$t_hour = -(1 / $k) * log($division);

$t_second = round($t_hour * 3600);

echo "Elapsed time: " . $t_second . " seconds.<br><br>";

$calculated_hour = floor($t_second / 3600);
$calculated_minute = floor(($t_second % 3600) / 60);
$calculated_second = $t_second % 60;

echo "$calculated_hour Hours, $calculated_minute Minutes, $calculated_second Seconds";

<?php

use Classes\DB;

$table = tblgrave;
$table2 = tblplot;


$plot = post("plot");
$grave = post("grave");

$check = DB::findOne($table, ["plot_id" => $plot, "grave_id" => $grave]);

$plottbl = DB::findOne($table2, ["num" => $plot]);

$book = DB::findOne(tblbooking, ["plot" => $plot, "grave" => $grave]);

$isBooked = $book ? 1 : 0;

if ($check) {
    response(["code" => 200, "name" => $check['grave'], "data" => $check, "plot" => $plottbl, "booked" => $isBooked]);
}

response(["code" => 404]);

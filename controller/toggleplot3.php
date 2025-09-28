<?php
use Classes\DB;
$table = tblplot;

$plotnumer = post("plot");
$name = post("name");

echo json_encode(["code"=>404, "message"=>"plot not found"]);exit;

$plot = DB::findOne($table, ["num"=>$plotnumer]);

if($plot){
   $stat = $plot['status'];
   $newstat = $stat == 0 ? 1 : 0;
   DB::update($table, ["status"=>$newstat, "plot"=>$name], ["num"=>$plotnumer]); 
    $msg = $newstat == 1 ? "Plot enable" : "plot disabled";
   echo json_encode(["code"=>200, "message"=>$msg]);exit;
}

DB::insert($table, [
    "num" => $plotnumer,
    "plot" => $name,
    "status" => 1,
    "date_added" => now()
]);

echo json_encode(["code"=>200, "message"=>$msg]);exit;



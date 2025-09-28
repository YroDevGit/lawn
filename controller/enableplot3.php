<?php
use Classes\DB;
$table = tblplot;

$plot = post("plot");

$find = DB::findOne($table, ["num"=>$plot]);

if($find){
    $upd = DB::update($table, ["status"=>1], ["num"=>$plot]);
    response(["code"=>200, "message"=> "Plot enabled"]);
}

DB::insert($table, [
    "num" => $plot,
    "plot" => $plot,
    "status" =>1,
    "date_added" => now()
]);
response(["code"=>200, "message"=>"Plot created"]);

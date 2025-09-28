<?php
use Classes\DB;
$table = tblplot;

$num = post("num");

$all = DB::findOne($table, ["num"=>$num]);

if(! $all){
    response(["code"=>300, "data"=>$all]);
}

response(["code"=>200, "data"=>$all]);


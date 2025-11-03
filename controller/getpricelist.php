<?php
use Classes\DB;
$table = tblpricelist;

$service_id = post("id");

$all = DB::findOne($table, ["id"=>$service_id]);

response(["code"=>200, "data"=>$all]);
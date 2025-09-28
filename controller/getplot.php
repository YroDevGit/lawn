<?php 
use Classes\DB;

$id = $_GET["plot"];

$data = DB::findOne(tblplot,["num"=>$id]);

response(["code"=>200, "data"=>$data]);
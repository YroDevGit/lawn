<?php
use Classes\DB;
$table = tblplot;

$plotid =$_GET['id'];
$plotname = post("plotname");
$status = post("status");
$long = post("long");
$lat =  post("lat");

if(! $plotname){
    response(["code" => 404, "message" => "Plotname is required"]);
}

if (! $long) {
    response(["code" => 404, "message" => "Longitude is required"]);
}

if (! $lat) {
    response(["code" => 404, "message" => "Latitude is required"]);
}

$status = $status == "11" ? "0" : "1";

DB::update($table, ["plot"=>$plotname, "status"=>$status, "longitude"=>$long, "latitude"=>$lat], ["num"=>$plotid]);

response(["code"=>200, "message"=>"OK"]);
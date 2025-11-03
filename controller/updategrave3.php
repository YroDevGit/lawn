<?php

use Classes\DB;

$table = tblgrave;

$id  = $_GET['id']; // parameter sng grave ID nga may 3 parts
$exp = explode("*", $id);
$_ = $exp[0]; // sign nga iya ga grave ni data
$plot = $exp[1]; // main ID sng plot
$g = $exp[2]; // main ID sng grave

$stat = post("grvstatus");
$gravename = post("gravename");
$service = post("services");
$long = post("long");
$lat = post("lat");

$price = post("price");
$dp = post("dp");

if (! $gravename) {
    response(["code" => 404, "message" => "Grave name is required"]);
}

if (! $id) {
    response(["code" => 404, "message" => "ID Error"]);
}

if (! $stat) {
    response(["code" => 404, "message" => "Status is required"]);
}

if (! $price) {
    response(["code" => 404, "message" => "Price is required"]);
}

if (! $dp) {
    response(["code" => 404, "message" => "Downpayment is required"]);
}

if (! $long) {
    response(["code" => 404, "message" => "Longitude is required"]);
}

if (! $lat) {
    response(["code" => 404, "message" => "Latitude is required"]);
}

if (! is_numeric($price)) {
    response(["code" => 404, "message" => "Please input valid price"]);
}

if (! is_numeric($dp)) {
    response(["code" => 404, "message" => "Please input valid downpayment"]);
}

$find = DB::findOne($table, ["plot_id" => $plot, "grave_id" => $g]);

$stat = $stat == "11" ? "0" : "1";

if ($find) {
    DB::update($table, [
        "status" => $stat,
        "grave" => $gravename,
        "code" => $id,
        "phase" => 3,
        "service" => $service,
        "price" => $price,
        "dp" => $dp,
        "longitude" => $long,
        "latitude" => $lat,
        "date_added" => now()
    ], ["plot_id" => $plot, "grave_id" => $g]);
    response(["code" => 200, "message" => "Grave updated", "stat" => $stat]);
}

DB::insert($table, [
    "plot_id" => $plot,
    "grave_id" => $g,
    "status" => $stat,
    "grave" => $gravename,
    "service" => $service,
    "code" => $id,
    "price" => $price,
    "dp" => $dp,
    "phase" => 3,
    "longitude" => $long,
    "latitude" => $lat,
    "date_added" => now()
]);


response(["code" => 200, "message" => "Grave Added"]);

<?php
use Classes\DB;
$table = tblbooking;

$fullname = post("fullname");
$contact = post("contact");
$address = post("address");
$gid = $_GET["id"];
$dname = post("dname");
$burdate = post("burdate");

$exp = explode("*", $gid);
$_ = $exp[0];
$plot = $exp[1];
$grave = $exp[2];

if(! $fullname){
    response(["code"=>101, "message"=> "Fullname is required"]);
}

if(! $contact){
    response(["code"=>101, "message"=> "Contact number is required"]);
}

if(! $address){
    response(["code"=>101, "message"=> "Address is required"]);
}

$find = DB::findOne($table, ["plot"=>$plot, "grave"=>$grave]);

if($find){
    response(["code"=>101, "message"=> "Selected grave is already reserved"]);
}


DB::insert($table,[
    "fullname" => $fullname,
    "contact" => $contact,
    "address" => $address,
    "d_name"=> $dname,
    "burial_date" => $burdate,
    "plot" => $plot,
    "grave" => $grave,
    "date_created" => now()
]);


response(["code"=>200, "message"=> "Grave reserved"]);

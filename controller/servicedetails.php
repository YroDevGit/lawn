<?php

use Classes\DB;

$id = post("id");

$all = DB::findOne(tblpricelist, ["id"=>$id]);

response(["code"=>200, "data"=>$all]);
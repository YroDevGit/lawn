<?php
use Classes\DB;

$result = DB::find(tblservices, ["status"=>1]);

response(["code"=>200, "data"=>$result]);
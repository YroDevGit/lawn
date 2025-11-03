<?php
use Classes\DB;

$result = DB::getAll(tblpricelist);

response(["code"=>200, "data"=>$result]);
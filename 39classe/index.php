<?php

require_once 'SqlBuilder.php';

$SqlBuilder = new SqlBuilder();

echo $sql->select("usuarios")->where("id = 1")->getQuery();
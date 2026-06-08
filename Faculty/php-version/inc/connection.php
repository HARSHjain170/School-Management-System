<?php

class connect
{
    public function connectivity()
    {
        $con= new mysqli("localhost","root","","php");
        return $con;
    }
}




?>
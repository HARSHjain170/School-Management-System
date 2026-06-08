<?php

class connect
{
    public function connectivity()
    {
        $con= new mysqli("localhost","root","","lmn");
        return $con;
    }
}




?>
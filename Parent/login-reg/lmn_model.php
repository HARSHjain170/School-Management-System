<?php

include_once 'conn.php';
$obj= new connection;
$con= $obj->connect();
class lmn_model
{
    public function insert($con,$table,$data)
    {
                $key=array_keys($data);
		$skey=implode(',',$key);
	        $value=array_values($data); 
		$svalue=implode("','",$value); 
		$ins="insert into $table($skey) values('$svalue')";
                $ins_q=$con->query($ins);
		return $ins;
    }
    public function select($con,$table)
    {
            $sel="select * from $table";
            $exe=$con->query($sel);
            while($fet=$exe->fetch_object())
            {
                    $row[]=$fet;
            }
            return $row;
    }
    
    public function select_where($con,$table,$where)
    {
         // select * from tablename where id=1
        $q="select * from $table where semester='$where'";
       
        $row=$con->query($q);
        
        while($result=$row->fetch_object())
        {
            $r[]=$result;
        }
//        return $r;        
    }
       
    public function join_two($con,$table1,$table2,$join)
    {
            $j="select * from $table1 JOIN $table2 ON $join";
            
            $j_ex=$con->query($j);
            
            while($result=$j_ex->fetch_object())
            {
                $r[]=$result;
            }
            return $r;
            
    }
        

}



?>

<?php

include_once './conn.php'; 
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
                //select * from table where id=1
             $q="select * from $table where 1=1";
             foreach ($where as $k => $v) 
                {
                $q.=" and $k='$v'";
                }
                       $row=$con->query($q);
                     return $row;
            }
            public function delete_row($con,$table,$where)
            {
                //delete from table where id=1
                $d="delete from $table where 1=1";
                
                foreach($where as $k=>$v)
                {
                    $d.=" and $k='$v'";
                }
                $row1=$con->query($d);
             
                         return $row1;
                
                
            }
           public function update_data($con,$table,$data,$where)
    {
        //update user set name='a', email='b' , contact='123' where id=1
        
        $q="update $table set";
        foreach($data as $k=>$v)
        {
            $q.= " $k= '$v',";
        }
        
        $q= rtrim($q,",");
        $q.=" where 1=1";
        
         foreach($where as $column=>$values)
        {
           $q.= " and $column= '$values'";
            
                                   
        }
      //  echo $q;
       // exit();
        $up=$con->query($q);
        return $up;
    }
    
    
}
    


?>

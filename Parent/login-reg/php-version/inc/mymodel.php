<?php
include './inc/connection.php';

$obj=  new connect();
$conn= $obj->connectivity();

class model 
{
    public function insert($conn,$table,$data)
    {
       // insert into tablename(c1,c2,c3) values(v1,v2,v3)
        
        $c=  array_keys($data);
        $column  = implode(",",$c);
        
        
         $v= array_values($data);
         $values = implode("','",$v);
        // print_r($v);exit;
      $q= "insert into $table($column) values('$values')";
  
        $conn->query($q);
    }
    
    public function select_all($conn,$table)
    {
        //select * from tablename
        $q= "select * from $table";
        $result= $conn->query($q);
        
        while($row= $result->fetch_object())
        {
           $r[]= $row;
        }
        return $r;
    }
    public function delete_row($conn,$table,$where)
    {
        // delete from tablename where id=1
        $q= "delete from $table where 1=1";
        
        foreach($where as $k=>$v)
        {
            $q.= " and $k= '$v'";
        }
        $conn->query($q);
      
    }
     public function edit_row($conn,$table,$where)
    {
        // select * from tablename where id=1
        $q= "select * from $table where 1=1";
        
        foreach($where as $k=>$v)
        {
            $q.= " and $k= '$v'";
        }
       
       $result=  $conn->query($q);
       $row= $result->fetch_object(); 
       return $row;
      
    }
    
    public function update_data($conn,$table,$data,$where)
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
        $conn->query($q);
    }
    
    public function join_two($conn,$col,$table1,$table2,$join)
    {
        // select * from user u join country c on u.cid=c.cid
       $q= "select $col from $table1 join $table2 on $join "; //xit;
        $result= $conn->query($q);
        
        while($row= $result->fetch_object())
        {
           $r[]= $row;
        }
        return $r;
    }
	
	  public function chk_login($conn,$table,$where)
    {
        // select * from tablename where id=1
        $q= "select * from $table where 1=1";
        
        foreach($where as $k=>$v)
        {
            $q.= " and $k= '$v'";
        }
       
	 
       $result=  $conn->query($q);
	   
	  $rowcount   = $result->num_rows;
	  
	  if($rowcount==1)
	  {
		  $row= $result->fetch_object(); 
          return $row;
	  }
	  else
	  {
		  return false;
	  }
	
	
	   
	   
       
      
    }
    
	
	
	
}




?>
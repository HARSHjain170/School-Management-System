<?php

class connection
{
	public function connect()
	{
		$conn=new MySQLi('localhost','root','','lmn');
		return $conn;
	}
}

?>

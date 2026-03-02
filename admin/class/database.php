<?php  
class database{
	private $host = "localhost";
	private $dbname = "HuynhTanTrien";
	private $username = "root";
	private $password = "";
	private $conn;

	public function connect(){
		$this->conn = null;
		try{
		//Bẫy lỗi
		$this->conn = new PDO("mysql:host=".$this->host.";dbname=".$this->dbname,$this->username,$this->password);
		$this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		}catch(PDOException $e){
		//Hiễn thị thông tin lỗi
			echo "Connection false: <br>".$e->getMessage();
		}
		return $this->conn;
	}
}
?>
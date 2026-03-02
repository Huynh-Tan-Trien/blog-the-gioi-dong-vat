<?php  
class mailset{
	private $table = "mailset";
	private $conn;

	public $id;
	public $email;
	public $mail_server;
	public $mail_user;
	public $mail_password;
	public $mail_port;
	public $created_at;
	public $updated_at;

	public function __construct($db){
		$this->conn = $db;
	}

	/*Đọc tất cả mẫu tin trong bảng*/
	public function readAll(){
		$sql = "SELECT * FROM $this->table";
		$stmt = $this->conn->prepare($sql);
		$stmt->execute();
		return $stmt;
	}

	/*Đọc mẫu tin theo id*/
	public function read(){
		$sql = "SELECT * FROM $this->table
				WHERE id = :get_id";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_id",$this->id);
		if($stmt->execute()){
			$row = $stmt->fetch();
			$this->id = $row['id'];
			$this->email = $row['email'];
			$this->mail_server = $row['mail_server'];
			$this->mail_user = $row['mail_user'];
			$this->mail_password = $row['mail_password'];
			$this->mail_port = $row['mail_port'];
			$this->created_at = $row['created_at'];
			$this->updated_at = $row['updated_at'];
		}
	}

	/*Thêm mới*/
	public function create(){
		$sql = "INSERT INTO $this->table
				SET email = :get_email,
					mail_server = :get_mail_server,
					mail_user = :get_mail_user,
					mail_password = :get_mail_password,
					mail_port = :get_mail_port,
					created_at = :get_created_at,
					updated_at = :get_updated_at";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_email",$this->email);
		$stmt->bindParam(":get_mail_server",$this->mail_server);
		$stmt->bindParam(":get_mail_user",$this->mail_user);
		$stmt->bindParam(":get_mail_password",$this->mail_password);
		$stmt->bindParam(":get_mail_port",$this->mail_port);
		$stmt->bindParam(":get_created_at",$this->created_at);
		$stmt->bindParam(":get_updated_at",$this->updated_at);
		return $stmt->execute();
	}

	/*Chỉnh sửa*/
	public function update(){
		$sql = "UPDATE $this->table 
				SET email = :get_email,
					mail_server = :get_mail_server,
					mail_user = :get_mail_user,
					mail_password = :get_mail_password,
					mail_port = :get_mail_port,
					updated_at = :get_updated_at
				WHERE id = :get_id";

		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_id",$this->id);
		$stmt->bindParam(":get_email",$this->email);
		$stmt->bindParam(":get_mail_server",$this->mail_server);
		$stmt->bindParam(":get_mail_user",$this->mail_user);
		$stmt->bindParam(":get_mail_password",$this->mail_password);
		$stmt->bindParam(":get_mail_port",$this->mail_port);
		$stmt->bindParam(":get_updated_at",$this->updated_at);
		return $stmt->execute();
	}

	/*Xoá*/
	public function delete(){
		$sql = "DELETE FROM $this->table
				WHERE id = :get_id";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_id",$this->id);
		return $stmt->execute();
	}
}
?>
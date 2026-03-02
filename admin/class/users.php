<?php  
class users{
	private $table = "users";
	private $conn;

	public $id;
	public $username;
	public $password;
	public $email;
	public $image;
	public $name;
	public $phone;
	public $role;
	public $status;
	public $email_verified;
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
			$this->username = $row['username'];
			$this->password = $row['password'];
			$this->email = $row['email'];
			$this->image = $row['image'];
			$this->name = $row['name'];
			$this->phone = $row['phone'];
			$this->role = $row['role'];
			$this->status = $row['status'];
			$this->email_verified = $row['email_verified'];
			$this->created_at = $row['created_at'];
			$this->updated_at = $row['updated_at'];
		}
	}

	public function roleAdmin(){
		$sql = "SELECT * FROM $this->table
				WHERE role = 2";
		$stmt = $this->conn->prepare($sql);
		$stmt->execute();
		return $stmt;
	}

	public function userLogin(){
		$sql = "SELECT * FROM $this->table
				WHERE username=:get_username AND password=:get_password";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_username",$this->username);
		$stmt->bindParam(":get_password",$this->password);
		$stmt->execute();
		return $stmt;
	}

	/*Thêm mới*/
	public function create(){
		$sql = "INSERT INTO $this->table
				SET username = :get_username,
					password = :get_password,
					email = :get_email,
					image = :get_image,
					name = :get_name,
					phone = :get_phone,
					role = :get_role,
					status = :get_status,
					email_verified = :get_email_verified,
					created_at = :get_created_at,
					updated_at = :get_updated_at";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_username",$this->username);
		$stmt->bindParam(":get_password",$this->password);
		$stmt->bindParam(":get_email",$this->email);
		$stmt->bindParam(":get_image",$this->image);
		$stmt->bindParam(":get_name",$this->name);
		$stmt->bindParam(":get_phone",$this->phone);
		$stmt->bindParam(":get_role",$this->role);
		$stmt->bindParam(":get_status",$this->status);
		$stmt->bindParam(":get_email_verified",$this->email_verified);
		$stmt->bindParam(":get_created_at",$this->created_at);
		$stmt->bindParam(":get_updated_at",$this->updated_at);
		return $stmt->execute();
	}

	/*Chỉnh sửa*/
	public function update(){
		$sql = "UPDATE $this->table 
				SET username = :get_username,
					password = :get_password,
					email = :get_email,
					image = :get_image,
					name = :get_name,
					phone = :get_phone,
					role = :get_role,
					status = :get_status,
					email_verified = :get_email_verified,
					updated_at = :get_updated_at
				WHERE id = :get_id";

		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_username",$this->username);
		$stmt->bindParam(":get_password",$this->password);
		$stmt->bindParam(":get_email",$this->email);
		$stmt->bindParam(":get_image",$this->image);
		$stmt->bindParam(":get_name",$this->name);
		$stmt->bindParam(":get_phone",$this->phone);
		$stmt->bindParam(":get_role",$this->role);
		$stmt->bindParam(":get_status",$this->status);
		$stmt->bindParam(":get_email_verified",$this->email_verified);
		$stmt->bindParam(":get_updated_at",$this->updated_at);
		$stmt->bindParam(":get_id",$this->id);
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
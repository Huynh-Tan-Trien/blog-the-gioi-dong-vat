<?php  
class sliders{
	private $table = "sliders";
	private $conn;

	public $id;
	public $title;
	public $image;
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
			$this->title = $row['title'];
			$this->image = $row['image'];
			$this->created_at = $row['created_at'];
			$this->updated_at = $row['updated_at'];
		}
	}

	/*Thêm mới*/
	public function create(){
		$sql = "INSERT INTO $this->table
				SET title = :get_title,
					image = :get_image,
					created_at = :get_created_at,
					updated_at = :get_updated_at";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_title",$this->title);
		$stmt->bindParam(":get_image",$this->image);
		$stmt->bindParam(":get_created_at",$this->created_at);
		$stmt->bindParam(":get_updated_at",$this->updated_at);
		return $stmt->execute();
	}

	/*Chỉnh sửa*/
	public function update(){
		$sql = "UPDATE $this->table 
				SET title = :get_title,
					image = :get_image,
					updated_at = :get_updated_at
				WHERE id = :get_id";

		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_title",$this->title);
		$stmt->bindParam(":get_image",$this->image);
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
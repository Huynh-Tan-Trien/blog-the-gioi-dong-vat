<?php  
class blogs{
	private $table = "blogs";
	private $conn;

	public $id;
	public $id_cate;
	public $id_user;
	public $title;
	public $content;
	public $image;
	public $status;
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

	public function readAllUser(){
		$sql = "SELECT * FROM $this->table
				WHERE status=1 AND id_user=:get_id_user";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_id_user",$this->id_user);
		$stmt->execute();
		return $stmt;
	}

	/*Đọc tất cả mẫu tin category*/
	public function readCategory(){
		$sql = "SELECT * FROM $this->table 
				WHERE id_cate= :get_id_cate";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_id_cate",$this->id_cate,PDO::PARAM_INT);
		$stmt->execute();
		return $stmt;
	}

	/*Đọc tất cả mẫu tin trong bảng*/
	public function readLimit(){
		$sql = "SELECT * FROM $this->table 
				LIMIT :get_start_record, :get_record_per_page";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_start_record",$this->start_record,PDO::PARAM_INT);
		$stmt->bindParam(":get_record_per_page",$this->record_per_page,PDO::PARAM_INT);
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
			$this->id_cate = $row['id_cate'];
			$this->id_user = $row['id_user'];
			$this->title = $row['title'];
			$this->content = $row['content'];
			$this->image = $row['image'];
			$this->status = $row['status'];
			$this->created_at = $row['created_at'];
			$this->updated_at = $row['updated_at'];
		}
	}

	/*Thêm mới*/
	public function create(){
		$sql = "INSERT INTO $this->table
				SET title = :get_title,
					content = :get_content,
					image = :get_image,
					id_cate = :get_id_cate,
					id_user = :get_id_user,
					status = 1,
					created_at = :get_created_at,
					updated_at = :get_updated_at";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_title",$this->title);
		$stmt->bindParam(":get_content",$this->content);
		$stmt->bindParam(":get_image",$this->image);
		$stmt->bindParam(":get_id_cate",$this->id_cate);
		$stmt->bindParam(":get_id_user",$this->id_user);
		$stmt->bindParam(":get_created_at",$this->created_at);
		$stmt->bindParam(":get_updated_at",$this->updated_at);
		return $stmt->execute();
	}

	/*Chỉnh sửa*/
	public function update(){
		$sql = "UPDATE $this->table 
				SET title = :get_title,
					content = :get_content,
					image = :get_image,
					id_cate = :get_id_cate,
					id_user = :get_id_user,
					status = :get_status,
					updated_at = :get_updated_at
				WHERE id = :get_id";

		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_title",$this->title);
		$stmt->bindParam(":get_content",$this->content);
		$stmt->bindParam(":get_image",$this->image);
		$stmt->bindParam(":get_id_cate",$this->id_cate);
		$stmt->bindParam(":get_id_user",$this->id_user);
		$stmt->bindParam(":get_status",$this->status);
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
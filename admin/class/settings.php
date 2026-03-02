<?php  
class settings{
	private $table = "settings";
	private $conn;

	public $id;
	public $site_name;
	public $site_logo;
	public $site_favicon;
	public $site_map;
	public $site_timezone;
	public $site_footer;
	public $site_about;
	public $contact_phone;
	public $contact_address;
	public $contact_email;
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
			$this->site_name = $row['site_name'];
			$this->site_logo = $row['site_logo'];
			$this->site_favicon = $row['site_favicon'];
			$this->site_map = $row['site_map'];
			$this->site_timezone = $row['site_timezone'];
			$this->site_footer = $row['site_footer'];
			$this->site_about = $row['site_about'];
			$this->contact_phone = $row['contact_phone'];
			$this->contact_address = $row['contact_address'];
			$this->contact_email = $row['contact_email'];
			$this->created_at = $row['created_at'];
			$this->updated_at = $row['updated_at'];
		}
	}

	/*Thêm mới*/
	public function create(){
		$sql = "INSERT INTO $this->table
				SET site_name = :get_site_name,
					site_logo = :get_site_logo,
					site_favicon = :get_site_favicon,
					site_map = :get_site_map,
					site_timezone = :get_site_timezone,
					site_footer = :get_site_footer,
					site_about = :get_site_about,
					contact_phone = :get_contact_phone,
					contact_address = :get_contact_address,
					contact_email = :get_contact_email,
					created_at = :get_created_at,
					updated_at = :get_updated_at";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_site_name",$this->site_name);
		$stmt->bindParam(":get_site_logo",$this->site_logo);
		$stmt->bindParam(":get_site_favicon",$this->site_favicon);
		$stmt->bindParam(":get_site_map",$this->site_map);
		$stmt->bindParam(":get_site_timezone",$this->site_timezone);
		$stmt->bindParam(":get_site_footer",$this->site_footer);
		$stmt->bindParam(":get_site_about",$this->site_about);
		$stmt->bindParam(":get_contact_phone",$this->contact_phone);
		$stmt->bindParam(":get_contact_address",$this->contact_address);
		$stmt->bindParam(":get_contact_email",$this->contact_email);
		$stmt->bindParam(":get_created_at",$this->created_at);
		$stmt->bindParam(":get_updated_at",$this->updated_at);
		return $stmt->execute();
	}

	/*Chỉnh sửa*/
	public function update(){
		$sql = "UPDATE $this->table 
				SET site_name = :get_site_name,
					site_logo = :get_site_logo,
					site_favicon = :get_site_favicon,
					site_map = :get_site_map,
					site_timezone = :get_site_timezone,
					site_footer = :get_site_footer,
					site_about = :get_site_about,
					contact_phone = :get_contact_phone,
					contact_address = :get_contact_address,
					contact_email = :get_contact_email,
					updated_at = :get_updated_at
				WHERE id = :get_id";

		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_id",$this->id);
		$stmt->bindParam(":get_site_name",$this->site_name);
		$stmt->bindParam(":get_site_logo",$this->site_logo);
		$stmt->bindParam(":get_site_favicon",$this->site_favicon);
		$stmt->bindParam(":get_site_map",$this->site_map);
		$stmt->bindParam(":get_site_timezone",$this->site_timezone);
		$stmt->bindParam(":get_site_footer",$this->site_footer);
		$stmt->bindParam(":get_site_about",$this->site_about);
		$stmt->bindParam(":get_contact_phone",$this->contact_phone);
		$stmt->bindParam(":get_contact_address",$this->contact_address);
		$stmt->bindParam(":get_contact_email",$this->contact_email);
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
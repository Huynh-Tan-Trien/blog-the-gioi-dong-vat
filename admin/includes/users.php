<?php

if (isset($_GET['del_id'])) {
    $users->id = $_GET['del_id'];
    $users->read();
    if ($users->image) {
        deleteImage($users->image, "../images/users/");
    }
    if ($users->delete()) {
        $message="Delete thành công";
    }
}
$rs = $users->readAll();
?>


<div class="col-md-12">
    <h1 class="page-header">User
    <span><a style="float:right" class="btn btn-primary btn btn-success" href="?page=add_users">Add new User</a></span>
    </h1>
</div>


    <!-- Advanced Tables -->
    <div class="panel panel-default">
        <div class="panel-heading">
             Advanced Tables
        </div>
        <div class="panel-body">
            <?php                
            if(isset($message)){
            ?>
                <div class="alert alert-success">
                    <?php echo $message; ?>
                </div>
            <?php  
            }
            ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover" id="dataTables-products">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Username</th>  
                            <th>Role</th>
                            <th>Status</th>   
                            <th>Created date</th> 
                            <th>Action</th>                       
                        </tr>
                    </thead>
                    <tbody>
                        <?php  
                        while($row = $rs->fetch())
                        {                                 
                        ?>
                            <tr class="odd gradeX">
                                <td><?php echo $row['id'] ?></td>
                                <td><img src="<?php echo "../images/users/".$row['image'] ?>" width=100px;></td>
                                <td><?php echo $row['name'] ?></td>
                                <td><?php echo $row['username'] ?></td>
                                <td><?php echo userRole($row['role']) ?></td>
                                <td><input type="checkbox" <?php echo $row['status']?"checked":"" ?>></td>
                                <td><?php echo $row['created_at']?></td>
                                <td>
                                    <a href="?page=users&del_id=<?php echo $row['id'] ?>" class="btn btn-danger">Delete</a>
                                    <a href="?page=edit_users&id=<?php echo $row['id'] ?>" class="btn btn-warning">Edit</a>
                                </td>                                            
                            </tr>
                        <?php  
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
    <!--End Advanced Tables -->
<script>
async function delProduct(id_product){
    var promise = await fetch("http://localhost:3000/products/"+id_product,{method:"Delete"});
    
    if (promise.ok) {
        alert("delete success");
    }   
}
</script>
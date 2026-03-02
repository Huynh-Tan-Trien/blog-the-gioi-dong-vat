<?php
if (isset($_GET['del_id'])) {
    $comments->id = $_GET['del_id'];
    if ($comments->delete()) {
        $message = "Deleted successfully!";
    }
}

$rs = $comments->readAll();
?>
<div class="col-md-12">
    <h1 class="page-header">Comments
    <!-- <span><a style="float:right" class="btn btn-primary btn btn-success" href="?page=add_comments">Add new comment</a></span> -->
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
                            <th>Comment</th>
                            <th>Id parent comment</th>
                            <th>Id blog</th>
                            
                            <th>Name</th>
                            <th>Email</th>
                            <th>Create date</th>
                            <th>Action</th>                                
                        </tr>
                    </thead>
                    <tbody>
                        <?php  
                        while($row = $rs->fetch())
                        {                                 
                        ?>
                            <tr class="odd gradeX">
                                <td>
                                    <?php echo $row['id'] ?>
                                </td>
                                <td><?php echo $row['comment'] ?></td>
                                <td><?php echo $row['id_parent_comment'] ?></td>
                                <td><?php echo $row['id_blog'] ?></td>
                                
                                <td><?php echo $row['name'] ?></td>
                                <td><?php echo $row['email'] ?></td>
                                <td><?php echo $row['created_at'] ?></td>
                                <td>
                                    <a href="?page=comments&del_id=<?php echo $row['id'] ?>" class="btn btn-danger">Delete</a>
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
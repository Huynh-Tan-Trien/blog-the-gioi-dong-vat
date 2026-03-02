<?php
if (isset($_GET['del_id'])) {
    $socials->id = $_GET['del_id'];
    if ($socials->delete()) {
        $message = "Deleted successfully!";
    }
}

$rs = $socials->readAll();
?>
<div class="col-md-12">
    <h1 class="page-header">Socials
    <span><a style="float:right" class="btn btn-primary btn btn-success" href="?page=add_socials">Social Links</a></span>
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
                            <th>Title</th>
                            <th>Icon</th>
                            <th>Url</th>
                            <th>Created Date</th>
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
                                <td><?php echo $row['title'] ?></td>
                                <td><?php echo $row['icon'] ?></td>
                                <td><?php echo $row['url'] ?></td>
                                <td><?php echo $row['created_at'] ?></td>
                                <td>
                                    <a href="?page=socials&del_id=<?php echo $row['id'] ?>" class="btn btn-danger">Delete</a>
                                    <a href="?page=edit_socials&id=<?php echo $row['id'] ?>" class="btn btn-warning">Edit</a>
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
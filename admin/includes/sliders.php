<?php
$rs = $sliders->readAll();
?>
<div class="col-md-12">
    <h1 class="page-header">Slider
    <span><a style="float:right" class="btn btn-primary btn btn-success" href="?page=add_sliders">Add new slider</a></span>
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
                            <th>Title</th>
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
                                 <td>
                                    <img src="../images/sliders/<?php echo $row['image'] ?>" width="100px" height="70px" alt="">
                                </td>
                                <td><?php echo $row['title'] ?></td>
                                <td>
                                    <a href="?page=sliders&del_id=<?php echo $row['id'] ?>" class="btn btn-danger">Delete</a>
                                    <a href="?page=edit_sliders&id=<?php echo $row['id'] ?>" class="btn btn-warning">Edit</a>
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
// async function delProduct(id_product){
//     var promise = await fetch("http://localhost:3000/products/"+id_product,{method:"Delete"});
    
//     if (promise.ok) {
//         alert("delete success");
//     }   
// }
</script>
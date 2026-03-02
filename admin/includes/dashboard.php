<?php 


$blogs = new blogs($db);
$users = new users($db);
$comments = new comments($db);
$subscribers = new subscribers($db);
?>
<div class="block">
    <div class="navbar navbar-inner block-header">
        <h1 class="muted pull-left">Dashboard</h1>
    </div>
    <div class="block-content collapse in">
        <div class="span3">
            <div class="panel panel-primary text-center no-boder bg-color-green">
                <h2 ><?php echo $blogs->readAll()->rowCount() ?></h2>
                <span class="label label-info" style="padding: 10px;">Blogs</span> 
            </div>
        </div>
        <div class="span3">
            <div class="chart-bottom-heading">
            <h2 ><?php echo $users->readAll()->rowCount() ?></h2>
            <span class="label label-info" style="padding: 10px;">Users</span>

            </div>
        </div>
        <div class="span3">
            <div class="chart-bottom-heading">
            <h2 ><?php echo $comments->readAll()->rowCount() ?></h2>
            <span class="label label-info" style="padding: 10px;">Comments</span>

            </div>
        </div>
        <div class="span3">
            <div class="chart-bottom-heading">
            <h2 ><?php echo $subscribers->readAll()->rowCount() ?></h2>
            <span class="label label-info" style="padding: 10px;">Subscribers</span>

            </div>
        </div>
    </div>
</div>

<?php
require_once("header.php");
require_once("sidebar.php");


$query="SELECT * from testimonials";
$recs=db::getRecords($query);
?>

<!-- main content start -->
<div class="main-content">
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card" style="background: #4b91f0;">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4 class="mb-0 text-dark">Testimonials</h4>
                        </div>
                        <div class="col-md-3"></div>
                        <div class="col-md-3">
                            <a href="add_testimonials.php" class="btn btn-primary w-100">Add Testimonials</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-25">
        <?php
		if($recs)
		{
			foreach($recs as $tes)
			{
				?>
        <div class="col-lg-4 col-6 col-xs-12">
            <div class="card main_card">
                <div class="card-body">
                    <img src="uploads/<?php  echo $tes['image'] ?>">
                    <h4 class="mt-4"><?php  echo $tes['name'] ?> </h4>
                    <p class="mt-3"><?php  echo $tes['dcp'] ?></p>
                    <h5 class="mt-3"><?php  echo $tes['designation'] ?></h5>

                    <div class="row">
                        <div class="col-md-6">
                            <a href="update_testimonials.php?id=<?php  echo $tes['id']; ?>"
                                class="btn btn-primary w-100 text-dark">Edit</a>
                        </div>
                        <div class="col-md-6">
                            <a href="action.php?del_testimonials=<?php  echo $tes['id']; ?>"
                                class="btn btn-outline-danger w-100 text-dark">Trash</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
			}
		}
		?>
    </div>

    <?php
	require_once("footer.php")
?>
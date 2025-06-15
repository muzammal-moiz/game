<?php
require_once ("header.php");
$id=$_GET['id'];
$query="SELECT * from game_post WHERE game_id='$id'";
$recs=db::getRecords($query);
?>
<div class="breadcrumbs_aree breadcrumbs_bg mb-140" data-bgimg="assets/img/bg/breadcrumbs-bg.webp">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs_text text-center">
                    <h1>User post</h1>
                    <ul class="d-flex justify-content-center">
                        <li><a href="index.php">Home </a></li>
                        <li> <span>//</span></li>
                        <li>Create Post</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="gaming_page_inner">
    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-lg-12 mb-50">
                <table class="table text-white text-center">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">person Need</th>
                            <th scope="col">Post Name</th>
                            <th scope="col">Date</th>
                            <th scope="col">Time</th>
                            <th scope="col">Enrollment</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
               if ($recs) {
                $i = 0;
                foreach ($recs as $rec) {
                    $i++;
                    ?>
                        <tr>
                            <th scope="row"><?php echo $i ?></th>
                            <td><?php echo $rec['person_need'] ?></td>
                            <td><?php echo $rec['post_name'] ?></td>
                            <td><?php echo $rec['date'] ?></td>
                            <td><?php echo $rec['time'] ?></td>
                            <td><button type="button" value="<?php echo $rec['id'] ?>" class="btn btn-primary insert"
                                    data-bs-toggle="modal" data-bs-target="#exampleModal">
                                    Enroll
                                </button></td>
                        </tr>
                        <?php
                }
            }
            ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="gaming_page_inner">
                    <div class="container mt-5 pt-5">
                        <form action="action.php" method="POST">
                            <div class="row">
                                <div class="col-lg-12 mb-50">
                                    <div class="form_input">
                                        <input name="name" placeholder="Username" type="text">
                                    </div>
                                    <input type="hidden" name="post_id" id="campaigns_id" value="">
                                    <select class="form-select w-100 mb-4" aria-label="Default select example"
                                        name="maicrophone">
                                        <option selected>I have a maicrophone</option>
                                        <option value="1">Yes</option>
                                        <option value="2">No</option>

                                    </select>
                                    <select class="form-select w-100 mb-4" aria-label="Default select example"
                                        name="future">
                                        <option selected>Want to play now in future</option>
                                        <option value="1">Now</option>
                                        <option value="2">Scheduled</option>
                                    </select>
                                    <select class="form-select w-100 mb-4" aria-label="Default select example"
                                        name="paltform">
                                        <option selected>Play with all paltform?</option>
                                        <option value="1">Cross</option>
                                        <option value="2">Only on my platform</option>
                                    </select>
                                    <div class="form_input">
                                        <div class="form_textarea">
                                            <textarea name="con_message"
                                                placeholder="Write a review from here"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="addpost" class="btn btn-primary">Add</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $(document).on('click', '.insert', function() {
        var campaigns = $(this).val();
        // alert("Campaign ID: " + campaigns);
        $('#campaigns_id').val(campaigns);
    });
});
</script>
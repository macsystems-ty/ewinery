<?php

$page_title = "Reviews Management";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| FETCH REVIEWS
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT

        reviews.*,

        customers.fullname,

        products.product_name,
        products.product_image

    FROM reviews

    LEFT JOIN customers
        ON customers.id = reviews.customer_id

    LEFT JOIN products
        ON products.id = reviews.product_id

    ORDER BY reviews.id DESC
");

$reviews = $stmt->fetchAll();

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="mb-1">
                            Reviews Management
                        </h3>

                        <p class="text-muted mb-0">
                            Moderate customer product reviews
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!--================================*
                REVIEWS TABLE
        *==================================-->

        <div class="card">

            <div class="card-body">

                <h4 class="header-title mb-4">
                    Customer Reviews
                </h4>

                <div class="table-responsive">

                    <table class="table table-hover"
                           id="reviewsTable">

                        <thead>

                            <tr>

                                <th>Product</th>
                                <th>Customer</th>
                                <th>Rating</th>
                                <th>Review</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach($reviews as $review): ?>

                            <tr>

                                <!-- PRODUCT -->

                                <td>

                                    <div class="d-flex align-items-center">

                                        <div class="mr-3">

                                            <?php if(!empty($review['product_image'])): ?>

                                                <img src="uploads/products/<?php echo $review['product_image']; ?>"
                                                     width="60"
                                                     height="60"
                                                     style="
                                                        object-fit:cover;
                                                        border-radius:10px;
                                                     ">

                                            <?php else: ?>

                                                <img src="images/no-image.png"
                                                     width="60"
                                                     height="60"
                                                     style="
                                                        object-fit:cover;
                                                        border-radius:10px;
                                                     ">

                                            <?php endif; ?>

                                        </div>

                                        <div>

                                            <strong>

                                                <?php echo e($review['product_name']); ?>

                                            </strong>

                                        </div>

                                    </div>

                                </td>

                                <!-- CUSTOMER -->

                                <td>

                                    <?php echo e($review['fullname']); ?>

                                </td>

                                <!-- RATING -->

                                <td>

                                    <?php

                                    $rating = (int)$review['rating'];

                                    for($i = 1; $i <= 5; $i++){

                                        if($i <= $rating){

                                            echo '⭐';

                                        } else {

                                            echo '☆';

                                        }

                                    }

                                    ?>

                                </td>

                                <!-- REVIEW -->

                                <td style="max-width:300px;">

                                    <?php echo nl2br(e($review['review'])); ?>

                                </td>

                                <!-- STATUS -->

                                <td>

                                    <?php if($review['review_status'] == 'Approved'): ?>

                                        <span class="badge badge-success">

                                            Approved

                                        </span>

                                    <?php elseif($review['review_status'] == 'Rejected'): ?>

                                        <span class="badge badge-danger">

                                            Rejected

                                        </span>

                                    <?php else: ?>

                                        <span class="badge badge-warning">

                                            Pending

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- DATE -->

                                <td>

                                    <?php echo date('d M Y', strtotime($review['created_at'])); ?>

                                </td>

                                <!-- ACTIONS -->

                                <td>

                                    <!-- APPROVE -->

                                    <a href="update-review-status?id=<?php echo $review['id']; ?>&status=Approved"
                                       class="btn btn-sm btn-success">

                                        Approve

                                    </a>

                                    <!-- REJECT -->

                                    <a href="update-review-status?id=<?php echo $review['id']; ?>&status=Rejected"
                                       class="btn btn-sm btn-warning">

                                        Reject

                                    </a>

                                    <!-- DELETE -->

                                    <a href="delete-review?id=<?php echo $review['id']; ?>"
                                       class="btn btn-sm btn-danger delete-review">

                                        Delete

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "inc/footer.php"; ?>

<script>

$(document).ready(function(){

    /*
    |--------------------------------------------------------------------------
    | DATATABLE
    |--------------------------------------------------------------------------
    */

    $('#reviewsTable').DataTable({

        responsive: true,

        pageLength: 10,

        ordering: true,

        autoWidth: false

    });

    /*
    |--------------------------------------------------------------------------
    | DELETE REVIEW
    |--------------------------------------------------------------------------
    */

    $('.delete-review').click(function(e){

        e.preventDefault();

        let deleteUrl = $(this).attr('href');

        Swal.fire({

            title: 'Delete Review?',

            text: 'This review will be deleted permanently.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#d33',

            confirmButtonText: 'Delete'

        }).then((result) => {

            if(result.isConfirmed){

                window.location.href = deleteUrl;

            }

        });

    });

});

</script>
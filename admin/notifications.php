<?php

$page_title = "Notifications Center";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| FETCH NOTIFICATIONS
|--------------------------------------------------------------------------
*/

$notificationsQuery = $pdo->query("
    SELECT

        notifications.*,

        customers.fullname,
        customers.email

    FROM notifications

    LEFT JOIN customers
        ON customers.id = notifications.customer_id

    ORDER BY notifications.id DESC
");

$notifications = $notificationsQuery->fetchAll();

/*
|--------------------------------------------------------------------------
| FETCH COMMUNICATION LOGS
|--------------------------------------------------------------------------
*/

$logsQuery = $pdo->query("
    SELECT *
    FROM communication_logs
    ORDER BY id DESC
");

$communicationLogs = $logsQuery->fetchAll();

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <h3 class="mb-1">

                    Notifications Center

                </h3>

                <p class="text-muted mb-0">

                    System alerts & communication logs

                </p>

            </div>

        </div>

        <!--================================*
                NOTIFICATIONS
        *==================================-->

        <div class="card mb-4">

            <div class="card-body">

                <h4 class="header-title mb-4">

                    Customer Notifications

                </h4>

                <div class="table-responsive">

                    <table class="table table-hover"
                           id="notificationsTable">

                        <thead>

                            <tr>

                                <th>Customer</th>
                                <th>Title</th>
                                <th>Message</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php if(count($notifications) > 0): ?>

                            <?php foreach($notifications as $notification): ?>

                                <tr>

                                    <!-- CUSTOMER -->

                                    <td>

                                        <?php if(!empty($notification['fullname'])): ?>

                                            <strong>

                                                <?php echo e($notification['fullname']); ?>

                                            </strong>

                                            <br>

                                            <small class="text-muted">

                                                <?php echo e($notification['email']); ?>

                                            </small>

                                        <?php else: ?>

                                            System

                                        <?php endif; ?>

                                    </td>

                                    <!-- TITLE -->

                                    <td>

                                        <?php echo e($notification['title']); ?>

                                    </td>

                                    <!-- MESSAGE -->

                                    <td style="max-width:300px;">

                                        <?php echo nl2br(e($notification['message'])); ?>

                                    </td>

                                    <!-- TYPE -->

                                    <td>

                                        <span class="badge badge-info">

                                            <?php echo ucfirst($notification['type']); ?>

                                        </span>

                                    </td>

                                    <!-- STATUS -->

                                    <td>

                                        <?php if($notification['is_read'] == 1): ?>

                                            <span class="badge badge-success">

                                                Read

                                            </span>

                                        <?php else: ?>

                                            <span class="badge badge-warning">

                                                Unread

                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <!-- DATE -->

                                    <td>

                                        <?php echo date('d M Y h:i A', strtotime($notification['created_at'])); ?>

                                    </td>

                                    <!-- ACTIONS -->

                                    <td>

                                        <?php if($notification['is_read'] == 0): ?>

                                            <a href="mark-notification-read?id=<?php echo $notification['id']; ?>"
                                               class="btn btn-sm btn-success">

                                                Mark Read

                                            </a>

                                        <?php endif; ?>

                                        <a href="delete-notification?id=<?php echo $notification['id']; ?>"
                                           class="btn btn-sm btn-danger delete-notification">

                                            Delete

                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <!--================================*
                COMMUNICATION LOGS
        *==================================-->

        <div class="card">

            <div class="card-body">

                <h4 class="header-title mb-4">

                    Communication Logs

                </h4>

                <div class="table-responsive">

                    <table class="table table-hover"
                           id="logsTable">

                        <thead>

                            <tr>

                                <th>Recipient</th>
                                <th>Type</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Date</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php if(count($communicationLogs) > 0): ?>

                            <?php foreach($communicationLogs as $log): ?>

                                <tr>

                                    <!-- RECIPIENT -->

                                    <td>

                                        <?php echo e($log['recipient']); ?>

                                    </td>

                                    <!-- TYPE -->

                                    <td>

                                        <span class="badge badge-primary">

                                            <?php echo ucfirst($log['type']); ?>

                                        </span>

                                    </td>

                                    <!-- SUBJECT -->

                                    <td>

                                        <?php echo e($log['subject']); ?>

                                    </td>

                                    <!-- STATUS -->

                                    <td>

                                        <?php if($log['status'] == 'Sent'): ?>

                                            <span class="badge badge-success">

                                                Sent

                                            </span>

                                        <?php elseif($log['status'] == 'Failed'): ?>

                                            <span class="badge badge-danger">

                                                Failed

                                            </span>

                                        <?php else: ?>

                                            <span class="badge badge-warning">

                                                Pending

                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <!-- DATE -->

                                    <td>

                                        <?php echo date('d M Y h:i A', strtotime($log['created_at'])); ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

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
    | DATATABLES
    |--------------------------------------------------------------------------
    */

    $('#notificationsTable').DataTable({

        responsive: true,

        pageLength: 10,

        ordering: true,

        autoWidth: false

    });

    $('#logsTable').DataTable({

        responsive: true,

        pageLength: 10,

        ordering: true,

        autoWidth: false

    });

    /*
    |--------------------------------------------------------------------------
    | DELETE NOTIFICATION
    |--------------------------------------------------------------------------
    */

    $('.delete-notification').click(function(e){

        e.preventDefault();

        let deleteUrl = $(this).attr('href');

        Swal.fire({

            title: 'Delete Notification?',

            text: 'This notification will be deleted permanently.',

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

<?php include "inc/scripts.php"; ?>
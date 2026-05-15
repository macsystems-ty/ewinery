<?php include("inc/header.php")?>
    <!--=========================*
           Main Section
   *===========================-->
    <div class="vz_main_container">
        <div class="vz_main_content">
            <div class="row">
                <div class="col-lg-4">
                    <div class="card card-icon rt_icon_card d-flex mb-mob-4 text-center">
                        <div class="card-body">
                            <span class="heading_icon">
                                <img src="images/icon-bg.png" alt="Icon">
                                <i class="feather ft-users"></i>
                            </span>
                            <div class="icon_specs">
                                <p>New Users</p>
                                <span>57893</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card card-icon rt_icon_card mb-mob-4 text-center">
                        <div class="card-body">
                            <span class="heading_icon">
                                <img src="images/icon-bg.png" alt="Icon">
                                <i class="feather ft-shopping-cart"></i>
                            </span>
                            <div class="icon_specs">
                                <p>Total Orders</p>
                                <span>670</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card card-icon rt_icon_card mb-0 text-center">
                        <div class="card-body">
                            <span class="heading_icon">
                                <img src="images/icon-bg.png" alt="Icon">
                                <i class="feather ft-briefcase"></i>
                            </span>
                            <div class="icon_specs">
                                <p>Active Projects</p>
                                <span>9466</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 stretched_card mt-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card_title d-flex flex-wrap justify-content-between align-items-center">
                                <div>
                                    <h4 class="card_title mb-0">Sales Statistics</h4>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center">
                                        <div class="mr-2 d-none d-md-block tab_links">
                                            <a href="#" class="active">Weekly</a>
                                            <a href="#">Yearly</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap mb-4">
                                <div class="mr-5 mt-3">
                                    <p class="text-muted">All Sales</p>
                                    <h3>+47%</h3>
                                </div>
                                <div class="mr-5 ml-3 mt-3">
                                    <p class="text-muted">Orders</p>
                                    <h3>957</h3>
                                </div>
                                <div class="ml-3 mt-3">
                                    <p class="text-muted">Purchases</p>
                                    <h3>$30K</h3>
                                </div>
                            </div>
                            <div id="sales_statistics_chart" class="flot-chart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mt-4">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="card_title d-flex flex-wrap justify-content-between align-items-center">
                                        <div>
                                            <h4 class="card_title mb-0">Referral Traffic</h4>
                                        </div>
                                        <div>
                                            <div class="d-flex align-items-center">
                                                <div class="mr-2 d-none d-md-block tab_links">
                                                    <a href="#" class="active">Hourly</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="referral_chart" class="echart"></div>
                                    <div class="referral_chart_labels">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <div>
                                                <span class="badge badge-dot badge-primary1"></span>
                                                <span class="ml-3">Email</span>
                                            </div>
                                            <span class="text-right">15.07%</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <div>
                                                <span class="badge badge-dot badge-primary2"></span>
                                                <span class="ml-3">Social</span>
                                            </div>
                                            <span class="text-right">18.83%</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <div>
                                                <span class="badge badge-dot badge-primary3"></span>
                                                <span class="ml-3">Google</span>
                                            </div>
                                            <span class="text-right">29.39%</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span class="badge badge-dot badge-primary4"></span>
                                                <span class="ml-3">Referral</span>
                                            </div>
                                            <span class="text-right">36.71%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-12 mt-4 stretched_card">
                    <div class="card">
                        <div class="card-body">
                            <div class="dropdown float-right">
                                <a href="#" class="dropdown-toggle arrow-none card-drop" data-toggle="dropdown" aria-expanded="false">
                                    <i class="ion-ios-more-outline"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="javascript:void(0);" class="dropdown-item">Weekly Report</a>
                                    <a href="javascript:void(0);" class="dropdown-item">Monthly Report</a>
                                    <a href="javascript:void(0);" class="dropdown-item">Action</a>
                                    <a href="javascript:void(0);" class="dropdown-item">Settings</a>
                                </div>
                            </div>
                            <h4 class="card_title mb-3">Recent Comments</h4>
                            <div class="table-responsive">
                                <table class="table table-centered table-hover mb-0">
                                    <tbody>
                                    <tr>
                                        <td>
                                            <div class="media recent_activity mt-2">
                                                <img class="mr-3 rounded-circle" src="images/team/member1.jpg" width="50" alt="Activity Image">
                                                <div class="media-body">
                                                    <h6 class="mt-0 mb-1">Jhon Doe
                                                        <small class="font-weight-normal d-block mt-1">18 Jan 2019 11:28
                                                            pm
                                                        </small>
                                                    </h6>
                                                    <span class="mt-2 d-block">Many desktop publishing</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="table-action text-center">
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle arrow-none card-drop" data-toggle="dropdown" aria-expanded="false">
                                                    <i class="ion-ios-more-outline"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <!-- item-->
                                                    <a href="javascript:void(0);" class="dropdown-item">Settings</a>
                                                    <!-- item-->
                                                    <a href="javascript:void(0);" class="dropdown-item">Action</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="media recent_activity mt-2">
                                                <img class="mr-3 rounded-circle" src="images/team/member2.jpg" width="50" alt="Activity Image">
                                                <div class="media-body">
                                                    <h6 class="mt-0 mb-1">David Ron
                                                        <small class="font-weight-normal d-block mt-1">18 Jan 2019 11:28
                                                            pm
                                                        </small>
                                                    </h6>
                                                    <span class="mt-2 d-block">Many desktop publishing</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="table-action text-center">
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle arrow-none card-drop" data-toggle="dropdown" aria-expanded="false">
                                                    <i class="ion-ios-more-outline"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <!-- item-->
                                                    <a href="javascript:void(0);" class="dropdown-item">Settings</a>
                                                    <!-- item-->
                                                    <a href="javascript:void(0);" class="dropdown-item">Action</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="media recent_activity mt-2">
                                                <img class="mr-3 rounded-circle" src="images/author/author-img1.jpg" width="50" alt="Activity Image">
                                                <div class="media-body">
                                                    <h6 class="mt-0 mb-1">Jhon Doe
                                                        <small class="font-weight-normal d-block mt-1">18 Jan 2019 11:28
                                                            pm
                                                        </small>
                                                    </h6>
                                                    <span class="mt-2 d-block">Many desktop publishing</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="table-action text-center">
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle arrow-none card-drop" data-toggle="dropdown" aria-expanded="false">
                                                    <i class="ion-ios-more-outline"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <!-- item-->
                                                    <a href="javascript:void(0);" class="dropdown-item">Settings</a>
                                                    <!-- item-->
                                                    <a href="javascript:void(0);" class="dropdown-item">Action</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->

                        </div> <!-- end card body-->
                    </div>
                </div>
                <div class="col-lg-8 col-md-12 mt-4 stretched_card">
                    <div class="card">
                        <div class="card-body">
                            <div class="card_title d-flex flex-wrap justify-content-between align-items-center">
                                <div>
                                    <h4 class="card_title mb-0">Daily Traffic Statistics</h4>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center">
                                        <form>
                                            <div class="form-group w-80 m-0">
                                                <select class="form-control form-control-sm">
                                                    <option>Month</option>
                                                    <option>Yesterday</option>
                                                    <option>Today</option>
                                                </select>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive mt-10">
                                <table class="table table-hover table-center">
                                    <thead>
                                    <tr>
                                        <td class="w-70">Avatar</td>
                                        <td class="w-30p">Name</td>
                                        <td>Order ID</td>
                                        <td>Sales</td>
                                        <td>Company</td>
                                        <td>Date Created</td>
                                        <td>Rating</td>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>
                                            <div class="avatar avatar-md">
                                                <img src="images/author/author-img1.jpg" alt="Image" class="img-responsive">
                                            </div>
                                        </td>
                                        <td class="text-nowrap">
                                            <div class="fw-600 ">Denis A. Short </div>
                                        </td>
                                        <td>547</td>
                                        <td>100$</td>
                                        <td>David Co.</td>
                                        <td>12-06-2019</td>
                                        <td class="fs-10 text-warning text-nowrap">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="avatar avatar-md">
                                                <img src="images/author/author-img2.jpg" alt="User" class="img-responsive">
                                            </div>
                                        </td>
                                        <td class="text-nowrap">
                                            <div class="fw-600 ">Barbara J.</div>
                                        </td>
                                        <td>6435</td>
                                        <td>8000$</td>
                                        <td>Market Co.</td>
                                        <td>21-09-2019</td>
                                        <td class="fs-10 text-warning text-nowrap">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="avatar avatar-md">
                                                <img src="images/author/author-img3.jpg" alt="User" class="img-responsive">
                                            </div>
                                        </td>
                                        <td class="text-nowrap">
                                            <div class="fw-600 ">Anthony E. Hurst</div>
                                        </td>
                                        <td>4765</td>
                                        <td>566$</td>
                                        <td>Querry Enterprise</td>
                                        <td>14-02-2019</td>
                                        <td class="fs-10 text-warning text-nowrap">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="avatar avatar-md">
                                                <img src="images/author/author-img4.jpg" alt="User" class="img-responsive">
                                            </div>
                                        </td>
                                        <td class="text-nowrap">
                                            <div class="fw-600 ">Wendy B. Franklin</div>
                                        </td>
                                        <td>6565</td>
                                        <td>900$</td>
                                        <td>Jhon & Sons</td>
                                        <td>12-06-2019</td>
                                        <td class="fs-10 text-warning text-nowrap">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-7 mt-4 stretched_card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <h4 class="card_title">Support Tickets</h4>
                                <div>
                                    <i class="feather ft-more-vertical text-muted"></i>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <!-- Projects table -->
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light">
                                    <tr>
                                        <th scope="col">Ticket ID</th>
                                        <th scope="col">Title</th>
                                        <th scope="col">Ticket Created</th>
                                        <th scope="col">Created By</th>
                                        <th scope="col">Progress</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <th scope="row">
                                            RBT4UB
                                        </th>
                                        <td>
                                            System Not Working
                                        </td>
                                        <td>
                                            14-06-2019
                                        </td>
                                        <td>
                                            Justin R. Woods
                                        </td>
                                        <td>
                                            <div>
                                                <span class="mb-2">60%</span>
                                                <div>
                                                    <div class="progress h-2p">
                                                        <div class="progress-bar bg-success" role="progressbar" style="width: 60%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            UGR78BH
                                        </th>
                                        <td>
                                            Login Issue
                                        </td>
                                        <td>
                                            12-09-2019
                                        </td>
                                        <td>
                                            George A. Paul
                                        </td>
                                        <td>
                                            <div>
                                                <span class="mb-2">80%</span>
                                                <div>
                                                    <div class="progress h-2p">
                                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 80%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            BHS35MJ
                                        </th>
                                        <td>
                                            Records Not Showing
                                        </td>
                                        <td>
                                            11-10-2019
                                        </td>
                                        <td>
                                            Bee M. Conner
                                        </td>
                                        <td>
                                            <div>
                                                <span class="mb-2">30%</span>
                                                <div>
                                                    <div class="progress h-2p">
                                                        <div class="progress-bar bg-secondary" role="progressbar" style="width: 30%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            NK89BY
                                        </th>
                                        <td>
                                            Layout Issue
                                        </td>
                                        <td>
                                            14-06-2019
                                        </td>
                                        <td>
                                            Jose E. Blaney
                                        </td>
                                        <td>
                                            <div>
                                                <span class="mb-2">40%</span>
                                                <div>
                                                    <div class="progress h-2p">
                                                        <div class="progress-bar bg-danger" role="progressbar" style="width: 40%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            NYS96NU
                                        </th>
                                        <td>
                                            System Not Working
                                        </td>
                                        <td>
                                            14-06-2019
                                        </td>
                                        <td>
                                            Roy B. Alcala
                                        </td>
                                        <td>
                                            <div>
                                                <span class="mb-2">70%</span>
                                                <div>
                                                    <div class="progress h-2p">
                                                        <div class="progress-bar bg-info" role="progressbar" style="width: 70%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 stretched_card mt-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <h4 class="card_title">Users Activity</h4>
                                <div>
                                    <i class="feather ft-more-vertical text-muted"></i>
                                </div>
                            </div>
                            <ul class="bullet-line-list">
                                <li>
                                    <p class="text-muted mb-2">24 Jan 2019</p>
                                    <p class="mb-2">User Logged in Successfully</p>
                                </li>
                                <li>
                                    <p class="text-muted mb-2">25 Mar 2019</p>
                                    <p class="mb-2">Architecto atque cupiditate</p>
                                </li>
                                <li>
                                    <p class="text-muted mb-2">26 Aug 2019</p>
                                    <p class="mb-2">Fugit illum laborum minima</p>
                                </li>
                                <li>
                                    <p class="text-muted mb-2">27 Nov 2019</p>
                                    <p class="mb-0">Consectetur adipisicing elit</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include "inc/footer.php"; ?>
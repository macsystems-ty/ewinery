<?php

require_once "../inc/connect.php";
require_once "../inc/session.php";
require_once "../inc/functions.php";

$admin_name = $_SESSION['admin_name'] ?? 'Administrator';

$page_title = $page_title ?? 'Dashboard';

?>
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>

    <!--=========================*
                Meta Data
    *===========================-->
    <meta charset="UTF-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description"
          content="Ewinery Premium Wine & Drinks Ecommerce Admin Dashboard">

    <!--=========================*
              Page Title
    *===========================-->
    <title>
        <?php echo $page_title; ?> | Ewinery Admin
    </title>

    <!--=========================*
                Favicon
    *===========================-->
    <link rel="shortcut icon"
          type="image/x-icon"
          href="images/favicon.png">

    <!--=========================*
            Bootstrap Css
    *===========================-->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <!--=========================*
              Main CSS
    *===========================-->
    <link rel="stylesheet" href="css/style.css">

    <!--=========================*
               Owl CSS
    *===========================-->
    <link href="css/owl.carousel.min.css"
          rel="stylesheet"
          type="text/css">

    <link href="css/owl.theme.default.min.css"
          rel="stylesheet"
          type="text/css">

    <!--=========================*
            Font Awesome
    *===========================-->
    <link rel="stylesheet"
          href="css/font-awesome.min.css">

    <!--=========================*
             Themify Icons
    *===========================-->
    <link rel="stylesheet"
          href="css/themify-icons.css">

    <!--=========================*
               Ionicons
    *===========================-->
    <link href="css/ionicons.min.css"
          rel="stylesheet"/>

    <!--=========================*
              EtLine Icons
    *===========================-->
    <link href="css/et-line.css"
          rel="stylesheet"/>

    <!--=========================*
              Feather Icons
    *===========================-->
    <link href="css/feather.css"
          rel="stylesheet"/>

    <!--=========================*
               Slick Menu
    *===========================-->
    <link rel="stylesheet"
          href="css/slicknav.min.css">

    <!--=========================*
              Modernizer
    *===========================-->
    <script src="js/modernizr-2.8.3.min.js"></script>

    <!--=========================*
               Metis Menu
    *===========================-->
    <link rel="stylesheet"
          href="css/metisMenu.css">

    <!--=========================*
               Perfect Scrollbar
    *===========================-->
    <link rel="stylesheet"
          href="css/perfect-scrollbar.min.css">

    <!--=========================*
              Flag Icons
    *===========================-->
    <link href="css/flag-icon.min.css"
          rel="stylesheet"/>

    <!--=========================*
            Google Fonts
    *===========================-->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:100,200,300,400,500,600,700,800,900"
          rel="stylesheet">

</head>

<body>

<!--=========================*
         Page Content
*===========================-->

<div class="vz_main_sec">

    <!--=========================*
               Sidebar
   *===========================-->

    <nav class="vz_navbar">

        <div class="navbar-wrapper">

            <div class="navbar-content scroll-div">

                <div class="vz_navigation">

                    <ul class="sidebar nav flex-column">

                        <li class="active">
                            <a class="nav-link text-center"
                               href="dashboard">

                                <i class="feather ft-home"></i>

                                <span>Dashboard</span>

                            </a>
                        </li>

                        <li>
                            <a class="nav-link text-center"
                               href="products">

                                <i class="feather ft-shopping-bag"></i>

                                <span>Products</span>

                            </a>
                        </li>

                        <li>
                            <a class="nav-link text-center"
                               href="categories">

                                <i class="feather ft-grid"></i>

                                <span>Categories</span>

                            </a>
                        </li>

                        <li>
                            <a class="nav-link text-center"
                               href="orders">

                                <i class="feather ft-shopping-cart"></i>

                                <span>Orders</span>

                            </a>
                        </li>

                        <li>
                            <a class="nav-link text-center"
                               href="customers">

                                <i class="feather ft-users"></i>

                                <span>Customers</span>

                            </a>
                        </li>

                        <li>
                            <a class="nav-link text-center"
                               href="inventory">

                                <i class="feather ft-package"></i>

                                <span>Inventory</span>

                            </a>
                        </li>

                        <li>
                            <a class="nav-link text-center"
                               href="reviews">

                                <i class="feather ft-star"></i>

                                <span>Reviews</span>

                            </a>
                        </li>

                        <li>
                            <a class="nav-link text-center"
                               href="coupons">

                                <i class="feather ft-tag"></i>

                                <span>Coupons</span>

                            </a>
                        </li>

                        <li>
                            <a class="nav-link text-center"
                               href="analytics">

                                <i class="feather ft-bar-chart-2"></i>

                                <span>Analytics</span>

                            </a>
                        </li>

                        <li>
                            <a class="nav-link text-center"
                               href="settings">

                                <i class="feather ft-settings"></i>

                                <span>Settings</span>

                            </a>
                        </li>

                    </ul>

                    <div class="sidebar_content">

                        <div class="vz_sidebar_link dashboard active">

                            <ul class="nav vz_inner_nav">

                                <li class="nav-item menu_title">
                                    <label>
                                        Ewinery Management
                                    </label>
                                </li>

                                <li class="nav-item">
                                    <a href="dashboard"
                                       class="nav-link">

                                        <i class="feather ft-activity mr-2"></i>

                                        Dashboard Overview

                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="orders"
                                       class="nav-link">

                                        <i class="feather ft-truck mr-2"></i>

                                        Delivery Tracking

                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="invoices"
                                       class="nav-link">

                                        <i class="feather ft-file-text mr-2"></i>

                                        Invoices

                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="banners"
                                       class="nav-link">

                                        <i class="feather ft-image mr-2"></i>

                                        Promotional Banners

                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="admins"
                                       class="nav-link">

                                        <i class="feather ft-user-check mr-2"></i>

                                        Admin Managers

                                    </a>
                                </li>

                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </nav>

    <!--=========================*
               End Sidebar
   *===========================-->

    <!--=========================*
               Header
   *===========================-->

    <header class="vz_main_header flex-grow-1 top_nav">

        <div class="container-fluid d-flex flex-row h-100 align-items-center">

            <!--=========================*
                     Logo
            *===========================-->

            <div class="text-center rt_nav_wrapper d-flex align-items-center">

                <a class="nav_logo rt_logo"
                   href="dashboard">

                    <img src="images/logo-dark.svg"
                         alt="Ewinery Logo"/>

                </a>

                <a class="nav_logo nav_logo_mob"
                   href="dashboard">

                    <img src="images/mobile-logo.svg"
                         alt="Ewinery Mobile Logo"/>

                </a>

            </div>

            <!--=========================*
                    End Logo
           *===========================-->

            <div class="nav_wrapper_main d-flex align-items-center justify-content-between flex-grow-1">

                <a class="vz_mobile_menu_icon mr-3 d-md-flex d_none_sm"
                   id="vz_mobileCollapseIcon"
                   href="javascript:void(0)">

                    <span></span>

                </a>

                <!-- SEARCH -->

                <form class="search-field d-md-flex d_none_sm"
                      action="#">

                    <div class="form-group mb-0">

                        <div class="input-group">

                            <div class="input-group-prepend">

                                <span class="input-group-text">

                                    <i class="feather ft-search"></i>

                                </span>

                            </div>

                            <input type="text"
                                   class="form-control"
                                   placeholder="Search products, orders, customers...">

                        </div>

                    </div>

                </form>

                <!-- RIGHT NAV -->

                <ul class="navbar-nav navbar-nav-right mr-0 ml-auto">

                    <!-- NOTIFICATIONS -->

                    <li class="nav-item dropdown">

                        <a class="nav-link count-indicator dropdown-toggle"
                           id="notificationDropdown"
                           href="#"
                           data-toggle="dropdown">

                            <i class="feather ft-bell"></i>

                            <span class="count"></span>

                        </a>

                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown rt-notification-list">

                            <div class="dropdown-item">

                                <p class="mb-0 font-weight-normal float-left">
                                    Ecommerce Notifications
                                </p>

                            </div>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item rt-notification-item">

                                <div class="rt-notification-thumbnail">

                                    <div class="rt-notification-icon">

                                        <i class="ti-shopping-cart text-primary mx-0"></i>

                                    </div>

                                </div>

                                <div class="rt-notification-item-content">

                                    <h6 class="rt-notification-subject font-weight-normal mb-1">
                                        New order received
                                    </h6>

                                    <p class="font-weight-light small-text mb-0">
                                        Awaiting processing
                                    </p>

                                </div>

                            </a>

                        </div>

                    </li>

                    <!-- PROFILE -->

                    <li class="nav-item nav-profile dropdown">

                        <a class="nav-link dropdown-toggle"
                           href="#"
                           data-toggle="dropdown"
                           id="profileDropdown">

                            <span class="profile_sec">

                                <span class="profile_name">

                                    <span class="hi_name">
                                        Hello,
                                    </span>

                                    <?php echo $admin_name; ?>

                                    <i class="feather ft-chevron-down"></i>

                                </span>

                                <img src="images/user.jpg"
                                     alt="profile"/>

                            </span>

                        </a>

                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown pt-2">

                            <a class="dropdown-item"
                               href="profile">

                                <i class="ti-user text-dark mr-3"></i>

                                Profile

                            </a>

                            <a class="dropdown-item"
                               href="settings">

                                <i class="ti-settings text-dark mr-3"></i>

                                Account Settings

                            </a>

                            <a class="dropdown-item"
                               href="change-password">

                                <i class="feather ft-lock text-dark mr-3"></i>

                                Update Password

                            </a>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item"
                               href="logout">

                                <i class="feather ft-power text-danger mr-3"></i>

                                Logout

                            </a>

                        </div>

                    </li>

                </ul>

                <!--=========================*
                       Mobile Menu
               *===========================-->

                <span class="d-lg-none">

                    <a class="vz_mobile_menu_icon ml-3"
                       id="vz_mobileCollapseIconMobile"
                       href="javascript:">

                        <span></span>

                    </a>

                </span>

                <!--=========================*
                     End Mobile Menu
               *===========================-->

            </div>

        </div>

    </header>

    <!--=========================*
               End Header
   *===========================-->
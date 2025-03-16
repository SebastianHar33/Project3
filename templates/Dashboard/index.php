<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Dashboard> $dashboard
 */
?>
<!DOCTYPE html>
<html lang="en">
<body>
<!-- Page Content-->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>
    <div class="row">

        <!-- Pending Requests Card Example -->
        <!--  <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Number of Custom Orders
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= h($customCount) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-pen-to-square fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->
        <!--<div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Number of Inquiries
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= h($inquiryCount) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-question fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->
        <!--<div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Number of Products
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= h($goodCount) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-fw fa-folder fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->
        <!--<div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Number of Users
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= h($userCount) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-user fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->
    </div>

    <!--<div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Latest Custom Orders</h6>
                </div>
                <div class="card-body">
                    <?php if (!empty($latestCustomOrders)): ?>
                        <ul class="list-group">
                            <?php foreach ($latestCustomOrders as $custom): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= h($custom->first_name) ?> <?= h($custom->last_name) ?> - <?= h($custom->created->format('Y-m-d H:i')) ?>
                                    <?= $this->Html->link('View', ['controller' => 'Custom', 'action' => 'view', $custom->form_id], ['class' => 'btn btn-primary btn-sm']) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No custom orders found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Latest Inquiries</h6>
                </div>
                <div class="card-body">
                    <?php if (!empty($latestInquiries)): ?>
                        <ul class="list-group">
                            <?php foreach ($latestInquiries as $inquiry): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= h($inquiry->first_name) ?> <?= h($inquiry->last_name)?> - <?= h($inquiry->created->format('Y-m-d H:i')) ?>
                                    <?= $this->Html->link('View', ['controller' => 'Inquiry', 'action' => 'view', $inquiry->inquiry_id], ['class' => 'btn btn-primary btn-sm']) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No inquiries found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>-->


    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Welcome to the Dashboard! Here’s a quick guide to help you navigate!</h6>
                </div>
                <div class="card-body">
                    <h6><strong><?= $this->Html->link('Content Management', ['plugin' => 'ContentBlocks', 'controller' => 'ContentBlocks', 'action' => 'index']) ?>
                            :</strong> Manage the content of the website. Change the title, name, logo, etc to your liking.</h6>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>


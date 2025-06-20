<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="icon" type="image/png" href="<?= $this->Url->build('/img/easyworks-logo-version-3.0.png') ?>?v=<?= time() ?>">

    <title>The Language Desk</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.7/css/dataTables.dataTables.min.css">
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.min.js"></script>


    <?= $this->Html->script(['sb-admin-2.min.js',"Chart.origin.js"]); ?>
    <?= $this->Html->css('/css/sb-admin-2.min.css') ?>
    <style>
        .error {
            font-size: 1rem;
        }
    </style>

    <!-- Bootstrap core JavaScript-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <?= $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')); ?>

</head>
<body id="page-top">
<div id="wrapper">
    <ul class="navbar-nav sidebar shadow-sm bg-white sidebar-light accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center py-3 mb-3 border-bottom" href="<?= $this->Url->build('/dashboard') ?>">
            <div class="sidebar-brand-icon">
                <?= $this->ContentBlock->image('logo', ['style' => 'max-width: 100px; height: auto;']); ?>
            </div>
            <div class="sidebar-brand-text mx-3"><?= $this->ContentBlock->text('website-title'); ?></div>
        </a>
        <li class="nav-item">
            <a class="nav-link" href="<?= $this->Url->build('/dashboard') ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <hr class="sidebar-divider d-none d-md-block">

        <li class="nav-item">
            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Jobs', 'action' => 'index', 'plugin' => false]) ?>">
                <i class="fa-solid fa-briefcase"></i>
                <span>Upcoming Jobs</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Jobs', 'action' => 'list', 'plugin' => false]) ?>">
                <i class="fa-solid fa-check-circle"></i>
                <span>Job History</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Jobs', 'action' => 'schedule', 'plugin' => false]) ?>">
                <i class="fas fa-calendar-alt"></i>
                <span>Schedule</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Payment', 'action' => 'index', 'plugin' => false]) ?>">
                <i class="fa-solid fa-dollar-sign"></i>
                <span>Payments</span>
            </a>
        </li>
        <hr class="sidebar-divider d-none d-md-block">

        <?php
        $sessionEmail = $this->getRequest()->getSession()->read('Admin.User.email');
        if (strtolower($sessionEmail) === strtolower($this->ContentBlock->text('admin_email'))):
            ?>            <li class="nav-item">
                <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Contact', 'action' => 'index', 'plugin' => false]) ?>">
                    <i class="fa-solid fa-dollar-sign"></i>
                    <span>Enquiry List</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Requests', 'action' => 'index', 'plugin' => false]) ?>">
                    <i class="fa-solid fa-dollar-sign"></i>
                    <span>Job Request List</span>
                </a>
            </li>
            <hr class="sidebar-divider d-none d-md-block">

        <?php endif; ?>


        <li class="nav-item">
            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Clients', 'action' => 'index', 'plugin' => false]) ?>">
                <i class="fa-solid fa-users"></i>
                <span>Clients</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Clients', 'action' => 'add', 'plugin' => false]) ?>">
                <i class="fa-solid fa-user-plus"></i>
                <span>Add Client</span>
            </a>
        </li>
        <hr class="sidebar-divider d-none d-md-block">

        <?php if ($this->request->getSession()->read('Admin.User')): ?>
            <li class="nav-item">
                <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'profile', 'plugin' => false]) ?>">
                    <i class="fas fa-user-circle"></i>
                    <span>My Profile</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        <?php endif; ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'guide', 'plugin' => false]) ?>">
                <i class="fa-solid fa-book"></i>
                <span>User Guide</span>
            </a>
        </li>
        <hr class="sidebar-divider d-none d-md-block">

        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>
    </ul>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>
                <!--<form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search" method="get" action="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'results']) ?>">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0 small" name="q" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2" required>
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>-->
                <ul class="navbar-nav ml-auto">
                    <!--<li class="nav-item dropdown no-arrow d-sm-none">
                        <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-search fa-fw"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                             aria-labelledby="searchDropdown">
                            <form class="form-inline mr-auto w-100 navbar-search">
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light border-0 small"
                                           placeholder="Search for..." aria-label="Search"
                                           aria-describedby="basic-addon2">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button">
                                            <i class="fas fa-search fa-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </li>-->
                    <!-- <li class="nav-item dropdown no-arrow">
                        <?php if ($this->request->getSession()->read('Admin.User')): ?>
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= h($this->request->getSession()->read('Admin.User.name')) ?></span> <!-- Show logged in user's name -->
                    </a>
                    <!-- Dropdown - User Information -->
                    <!--<div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="<?= $this->Url->build(["plugin" => false,'controller' => 'Users', 'action' => 'profile'], ["class"=>"nav-link"]) ?>">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div> -->
                    <?php else: ?>
                        <!-- If not logged in, show login/register links -->
                        <!--<a href="<?= $this->Url->build(["plugin" => false,'controller' => 'Users', 'action' => 'login', 'class' => "nav-link"]) ?>">Login</a> -->
                        <!--<a href="<?= $this->Url->build(["plugin" => false,'controller' => 'User', 'action' => 'register', 'class' => "nav-link"]) ?>">Register</a>-->
                    <?php endif; ?>
                    <!--</li> -->
                </ul>
            </nav>
            <?= $this->Flash->render() ?>
            <?php

            echo $this->Html->scriptBlock("
                            window.addEventListener('DOMContentLoaded', function(){
                            setTimeout(function(){
                            document.querySelectorAll('.flash-message, .alert').forEach(function(el){

                            el.style.transition = 'opacity 0.5s ease';
                            el.style.opacity = '0';

                            setTimeout(function(){ el.remove(); }, 500);
                            });
                        }, 3000);
                    });
                ");
            ?>
            <?= $this->fetch('content') ?>
        </div>


        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span><?= $this->ContentBlock->text('copyright-message'); ?></span>
                </div>
            </div>
        </footer>

    </div>

</div>

<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <a class="btn btn-primary" href="<?= $this->Url->build(["plugin" => false,'controller' => 'Users', 'action' => 'logout']) ?>">Logout</a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="globalConfirmModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header bg-white">
                <h5 class="modal-title ">
                    <i class="text-success"></i> Please Confirm
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body text-dark">
                <p id="globalConfirmMessage">Are you sure?</p>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="globalConfirmYes" class="btn btn-success">Confirm</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="globalDeleteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header bg-white">
                <h5 class="modal-title ">
                    <i class="fas fa-exclamation-triangle mr-2 text-danger"></i> Please Confirm
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body text-dark">
                <p id="globalDeleteMessage">Are you sure?</p>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="globalDeleteYes" class="btn btn-danger">Confirm</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="globalRevertModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header bg-white">
                <h5 class="modal-title">
                    <i class="fas fa-undo-alt text-warning mr-2"></i> Please confirm
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body text-dark">
                <p id="globalRevertMessage">Are you sure?</p>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="globalRevertYes" class="btn btn-warning">Revert</button>
            </div>
        </div>
    </div>
</div>


<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js"></script>

<!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

<script>
    $(document).ready(function () {
        $('#dataTable').DataTable();
    });
</script>

<script>
    $('#sidebarToggleTop').on('click', function () {
        $('body').toggleClass('sidebar-toggled');
        $('.sidebar').toggleClass('toggled');
    });

    $('#sidebarToggle').on('click', function () {
        $('body').toggleClass('sidebar-toggled');
        $('.sidebar').toggleClass('toggled');
    });

    let confirmElement = null;

    $(document).on('click', 'button.confirm-action[data-confirm]', function (e) {
        e.preventDefault();

        confirmElement = $(this);
        const message = confirmElement.data('confirm') || 'Are you sure?';
        $('#globalConfirmMessage').text(message);
        $('#globalConfirmModal').modal('show');
    });

    $('#globalConfirmYes').on('click', function () {
        $('#globalConfirmModal').modal('hide');

        if (confirmElement) {
            confirmElement.closest('form').submit();
        }

        confirmElement = null;
    });

    $(document).on('click', 'button.delete-job[data-confirm]', function (e) {
        e.preventDefault();

        confirmElement = $(this);
        const message = confirmElement.data('confirm') || 'Are you sure you want to delete this job?';
        $('#globalDeleteMessage').text(message);
        $('#globalDeleteModal').modal('show');
    });

    $('#globalDeleteYes').on('click', function () {
        $('#globalDeleteModal').modal('hide');

        if (confirmElement) {
            confirmElement.closest('form').submit();
        }

        confirmElement = null;
    });

    $(document).on('click', 'button.revert-job[data-confirm]', function (e) {
        e.preventDefault();

        confirmElement = $(this);
        const message = confirmElement.data('confirm') || 'Are you sure you want to revert this job?';
        $('#globalRevertMessage').text(message);
        $('#globalRevertModal').modal('show');
    });

    $('#globalRevertYes').on('click', function () {
        $('#globalRevertModal').modal('hide');

        if (confirmElement) {
            confirmElement.closest('form').submit();
        }

        confirmElement = null;
    });



</script>
<?= $this->fetch('script') ?>
</body>
</html>

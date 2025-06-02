<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="icon" type="image/png" href="<?= $this->Url->build('/img/easyworks-logo-version-3.0.png') ?>?v=<?= time() ?>">

    <title>EasyWorks - <?= $this->fetch('title') ?></title>

    <!-- Custom fonts for this template -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Custom styles for this template -->
    <?= $this->Html->css('/css/sb-admin-2.min.css') ?>
    <style>
        .error {
            font-size: 1rem;
        }
        .bg-login-image,
        .bg-register-image,
        .bg-password-image {
            background-size: cover !important;
            background-position: center !important;
        }
        .bg-login-image {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('<?= $this->Url->image('/img/login-bg.jpg') ?>');
        }
        .bg-register-image {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('<?= $this->Url->image('/img/register-bg.jpg') ?>');
        }
        .bg-password-image {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('<?= $this->Url->image('/img/forgot-password-bg.jpg') ?>');
        }
    </style>
</head>
<body class="bg-gradient-primary">

    <!-- Flash messages -->
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <?php
                // 自定义闪现消息样式
                $this->Flash->setConfig('error', [
                    'element' => 'flash/error',
                    'params' => ['class' => 'alert alert-danger shadow']
                ]);
                $this->Flash->setConfig('success', [
                    'element' => 'flash/success',
                    'params' => ['class' => 'alert alert-success shadow']
                ]);
                $this->Flash->setConfig('warning', [
                    'element' => 'flash/warning',
                    'params' => ['class' => 'alert alert-warning shadow']
                ]);
                $this->Flash->setConfig('info', [
                    'element' => 'flash/info',
                    'params' => ['class' => 'alert alert-info shadow']
                ]);

                echo $this->Flash->render();
                ?>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <?= $this->fetch('content') ?>

    <!-- Bootstrap core JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages -->
    <?= $this->Html->script('/js/sb-admin-2.min.js') ?>

</body>
</html>

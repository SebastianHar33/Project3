<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <title>The Language Desk</title>
    <link rel="icon" type="image/png" href="<?= $this->Url->build('/img/favicon') ?>?v=<?= time() ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">

    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
    <?= $this->Html->css('/css/fontawesome.css') ?>
    <?= $this->Html->css('/css/templatemo-villa-agency.css') ?>
    <?= $this->Html->css('/css/owl.css') ?>
    <?= $this->Html->css('/css/animate.css') ?>
</head>

<body>

<div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
        <span class="dot"></span>
        <div class="dots">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</div>


<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <a href="<?= $this->Url->build(['controller' => 'Landing', 'action' => 'index', 'plugin' => false]) ?>" class="logo">
                        <h1><?= $this->ContentBlock->text("landing-title") ?></h1>
                    </a>
                    <ul class="nav">
                        <li><a href="<?= $this->Url->build(['controller' => 'Landing', 'action' => 'index', 'plugin' => false]) ?>">Home</a></li>
                        <li><a href="<?= $this->Url->build(['controller' => 'Landing', 'action' => 'index', 'plugin' => false]) ?>#about">About Us</a></li>
                        <li><a href="<?= $this->Url->build(['controller' => 'Landing', 'action' => 'index', 'plugin' => false]) ?>#services">Services</a></li>
                        <li><a href="<?= $this->Url->build(['controller' => 'Landing', 'action' => 'index', 'plugin' => false]) ?>#contact">Contact Us</a></li>
                        <li class="booking-cta"><a href="<?= $this->Url->build(['controller'=>'Requests','action'=>'choose','plugin'=>false]) ?>"><i class="fas fa-calendar-alt me-1"></i> Make a booking</a></li>
                        <li></li>
                    </ul>
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</header>
<?= $this->Flash->render() ?>
<main>
    <?= $this->fetch('content') ?>
</main>
<footer class="bg-dark text-white py-4 mt-5">
    <div class="container">
        <div class="row justify-content-between align-items-center text-center text-lg-start">
            <div class="col-lg-6 mb-3 mb-lg-0">
                <span><?= $this->ContentBlock->text('copyright-message'); ?></span>
            </div>
            <div class="col-lg-6 text-lg-end">
                <ul class="list-inline mb-0 small">
                    <li class="list-inline-item">
                        <a href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'privacy']) ?>" class="text-white text-decoration-none">Privacy Policy</a>
                    </li>
                    <li class="list-inline-item">|</li>
                    <li class="list-inline-item">
                        <a href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'terms']) ?>" class="text-white text-decoration-none">Terms & Conditions</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<style>
    .header-area .main-nav .logo h1 {
        white-space: nowrap;        /* Prevents wrapping */
        text-overflow: ellipsis;    /* Adds "..." if too long */
        max-width: 200px;           /* Adjust as needed */
        font-size: 1.5rem;          /* Adjust size for balance */
        margin: 0;
        padding: 0;
    }

    .header-area .main-nav .nav .booking-cta a {
        padding-right: 15px;
    }

    .header-area .main-nav .nav .booking-cta a {
        background-color: #1e1e1e;
        color: #fff;
        font-size: 14px;
        font-weight: 400;
        text-transform: none;
        border-radius: 20px;
        padding-left: 0px;
    }

    .header-area .main-nav .nav .booking-cta a i {
        background-color: #f35525;
        display: inline-block;
        width: 40px;
        height: 40px;
        text-align: center;
        line-height: 40px;
        margin-right: 10px;
        border-radius: 50%;
        margin-left: -1px;
    }

    .header-area .main-nav .nav .booking-cta:hover a {
        background-color: #1e1e1e;
    }

    .header-area .main-nav .nav .booking-cta:hover a i {
        color: #fff;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?= $this->Html->script([
    'isotope.min.js',
    "Chart.origin.js",
    "owl-carousel.js",
    "counter.js",
    "custom.js"
]); ?>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ZozuMed</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body {
            background: #f8f4e8;
            font-family: "Josefin Sans", sans-serif;
        }

        /* HERO SECTION */
        .hero {
            background: url('https://images.unsplash.com/photo-1584467735821-68f1874465d4?auto=format&fit=crop&w=1400&q=60') center/cover no-repeat;
            padding: 6rem 1rem;
            text-align: center;
            color: white;
            position: relative;
        }
        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.55);
        }
        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
        }

        /* ABOUT CARD */
        .about-card {
            background: #188DDE;
            color: white;
            border-radius: 12px;
            padding: 2rem;
            margin-top: -3rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }

        .service-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            transition: .3s;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-icon {
            font-size: 2.5rem;
            color: #188DDE;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: 2rem;
            text-align: center;
            font-weight: 700;
            margin: 4rem 0 2rem;
        }

    </style>
</head>
<body>

<?php include('head.php'); ?>

<!-- HERO BANNER -->
<div class="hero">
    <div class="hero-content">
        <h1>ZozuMed – Эрүүл мэндийн үнэн зөв мэдээллийн төв</h1>
        <p class="mt-3 fs-5">Эмийн мэдээлэл · Өвчин · Эмчийн зөвлөгөө</p>
    </div>
</div>
<hr>

<main class="container">

    <!-- 3 SERVICES -->
    <h2 class="section-title">Бидний үйлчилгээ</h2>

    <div class="row g-4 mb-5">
        <div class="col-lg-4 col-md-6">
            <div class="service-card">>
                <i class="fa-solid fa-pills service-icon"></i>
                <h4>Эмийн мэдээлэл</h4>
                <p>Эмийн зориулалт, хэрэглээ, заалт, гаж нөлөө, харилцан үйлчлэлийн мэдээлэл.</p>
                <a href="page2.php" class="btn btn-primary btn-lg">Эмийн мэдээлэл рүү очих</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <i class="fa-solid fa-heart-pulse service-icon"></i>
                <h4>Өвчний мэдээлэл</h4>
                <p>Өвчний шинж тэмдэг, шалтгаан, оношлогоо, эмчилгээ, урьдчилан сэргийлэлт.</p>
                <a href="page3.php" class="btn btn-primary btn-lg">Өвчний мэдээлэл рүү очих</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <i class="fa-solid fa-user-doctor service-icon"></i>
                <h4>Эмчийн зөвлөгөө</h4>
                <p>Мэргэжлийн эмч нарын өдөр тутмын эрүүл мэндийн зөвлөмж, зөв дадлууд.</p>
                <a href="page4.php" class="btn btn-primary btn-lg">Эмийн мэдээлэл рүү очих</a>
            </div>
        </div>
    </div>

    <!-- OUR GOAL SECTION -->
    <h2 class="section-title">Манай зорилго</h2>

    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="p-4 bg-white shadow rounded">
                <p class="fs-5">
                    ZozuMed нь Монголчуудын эрүүл мэндийн боловсролыг нэмэгдүүлэх, өвчнөөс урьдчилан сэргийлэх цахим орчны
                    мэдээллийн томоохон платформ болох зорилготой. Бид ирээдүйд онлайн зөвлөгөө, оношлогооны үйлчилгээ
                    нэвтрүүлэхээр зорин ажиллаж байна.
                </p>
            </div>
        </div>
    </div>

</main>

<?php include('footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Эмийн мэдээлэл - ZozuMed</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background: #f8f4e8;
            font-family: "Josefin Sans", sans-serif;
        }

        .section-title {
            font-size: 2rem;
            text-align: center;
            font-weight: 700;
            margin: 4rem 0 2rem;
        }

        .medicine-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            transition: .3s;
        }

        .medicine-card:hover {
            transform: translateY(-5px);
        }

        .medicine-name {
            color: #188DDE;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .medicine-desc {
            margin-bottom: 1rem;
            color: #555;
        }

        ul {
            padding-left: 1.2rem;
            margin-bottom: 0;
        }

        ul li {
            margin-bottom: 0.5rem;
        }

        .search-box {
            text-align: center;
            margin-bottom: 2rem;
        }

        .search-box input {
            width: 50%;
            padding: 0.5rem 1rem;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #aaa;
        }
    </style>
</head>
<body>

<?php include('head.php'); ?>

<main class="container mt-5">

    <h2 class="section-title">Эмийн мэдээлэл</h2>

    <div class="search-box">
        <input type="text" placeholder="Эмийн нэрээр хайх..." id="searchInput">
    </div>

    <div class="row g-4" id="medicineList">

        <div class="col-lg-4 col-md-6">
            <div class="medicine-card">
                <h4 class="medicine-name">Парацетамол</h4>
                <p class="medicine-desc">Халууралт бууруулах, өвдөлт намдаах үйлчилгээтэй.</p>
                <ul>
                    <li><strong>Тун:</strong> 500mg</li>
                    <li><strong>Давтамж:</strong> 6–8 цагт 1</li>
                    <li><strong>Анхаарах зүйл:</strong> Хэтрүүлж ууж болохгүй</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="medicine-card">
                <h4 class="medicine-name">Ибупрофен</h4>
                <p class="medicine-desc">Үрэвсэл дарах, өвдөлт намдаах үйлчилгээтэй.</p>
                <ul>
                    <li><strong>Тун:</strong> 200–400mg</li>
                    <li><strong>Давтамж:</strong> 6 цаг тутам</li>
                    <li><strong>Анхаарах зүйл:</strong> Ходоод цочроодог</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="medicine-card">
                <h4 class="medicine-name">Цетрин</h4>
                <p class="medicine-desc">Харшлын үед хэрэглэнэ.</p>
                <ul>
                    <li><strong>Тун:</strong> 10mg</li>
                    <li><strong>Давтамж:</strong> Өдөрт 1</li>
                    <li><strong>Анхаарах зүйл:</strong> Нойрмоглох боломжтой</li>
                </ul>
            </div>
        </div>

    </div>

</main>

<?php include('footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

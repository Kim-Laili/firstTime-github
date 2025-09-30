<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jastip (Jasa Titip)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/styles.css">
    <style>
        body {
        background-color: #f9c4d2;
        color: #5c2e67;
        font-family: 'Segoe UI', sans-serif;
        }
        .intro-section {
        margin-top: 40px;
        margin-bottom: 40px;
        }
        .profile-row {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 50px;
        flex-wrap: wrap;
        padding-top: 80px;
        }
        .profile-img {
        width: 320px;
        height: 320px;
        object-fit: cover;
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.09);
        animation: fadeIn 1s 0.7s backwards;
        margin-bottom: 0;
        }
        @keyframes fadeIn {
        from { opacity: 0; transform: scale(.95);}
        to { opacity: 1; transform: scale(1);}
        }
        .hello-title {
        font-size: 2.1rem;
        font-weight: 700;
        color: #333;
        letter-spacing: 0.03em;
        line-height: 1.2;
        animation: fadeInHello 1s 0.2s backwards, shakeX 1.5s infinite linear alternate;
        margin-bottom: 0;
        margin-top: 0;
        text-align: left;
        white-space: pre-line;
        user-select: none;
        margin-left: 10px;
        }
        @keyframes fadeInHello {
        from { opacity: 0; transform: translateX(20px);}
        to { opacity: 1; transform: translateX(0);}
        }
        @keyframes shakeX {
        0% { transform: translateX(0);}
        20% { transform: translateX(-3px);}
        40% { transform: translateX(3px);}
        60% { transform: translateX(-2px);}
        80% { transform: translateX(2px);}
        100% { transform: translateX(0);}
        }
        .profile-info {
        margin-top: 30px;
        }
        .icon-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 16px;
        animation: fadeInUp 1.2s cubic-bezier(.61,-0.02,.3,1.02);
        }
        @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(60px);}
        to { opacity: 1; transform: translateY(0);}
        }
        .icon-box i {
        font-size: 2rem;
        color:rgba(252, 204, 242, 0.57);
        margin-bottom: 8px;
        }
        .section-light {
        background:rgba(252, 204, 244, 0.57);
        padding: 42px 0;
        }
        .exp-card {
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 16px rgba(0,0,0,0.05);
        padding: 20px;
        margin-bottom: 24px;
        min-height: 180px;
        transition: box-shadow 0.3s, transform 0.4s cubic-bezier(.61,-0.02,.3,1.02);
        overflow: hidden;
        position: relative;
        z-index: 1;
        }
        .exp-img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        margin-bottom: 24px;  /* JARAK LEBIH BESAR */
        margin-left: auto;
        margin-right: auto;
        display: block;
        box-shadow: 0 4px 16px rgba(0,0,0,0.09);
        animation: expZoomIn 0.9s cubic-bezier(.61,-0.02,.3,1.02) backwards;
        transition: transform 0.4s cubic-bezier(.61,-0.02,.3,1.02), box-shadow 0.3s;
        }
        @keyframes expZoomIn {
        from { opacity: 0; transform: scale(0.6);}
        to { opacity: 1; transform: scale(1);}
        }
        .exp-card:hover .exp-img {
        transform: scale(1.10) rotate(-2deg);
        box-shadow: 0 8px 32px rgba(0,0,0,0.13);
        }
        .exp-card .exp-content {
        transition: transform 0.4s cubic-bezier(.61,-0.02,.3,1.02), opacity 0.4s cubic-bezier(.61,-0.02,.3,1.02);
        }
        .exp-card:hover {
        box-shadow: 0 8px 32px rgba(0,0,0,0.15);
        transform: translateY(-12px) scale(1.035);
        }
        .exp-card:hover .exp-content {
        transform: translateY(-18px);
        opacity: 1;
        }
        .footer {
        background:rgba(230, 36, 156, 0.57);
        color: #fff;
        padding: 16px 0;
        text-align: center;
        letter-spacing: 0.03em;
        }
        @media (max-width: 991px) {
        .profile-row {
            flex-direction: column;
            gap: 18px;
        }
        .profile-img { width: 90vw; max-width: 350px; height: auto;}
        .hello-title { text-align: center; font-size: 1.6rem; margin-left: 0; }
        }
        @media (max-width: 767px){
        .profile-img { width: 100%; height: auto;}
        .intro-section { margin-top: 18px;}
        .hello-title { font-size: 1.2rem; }
        .exp-img { width: 90px; height: 90px; margin-bottom: 18px; }
        }
        .button {
        background-color:rgba(255, 139, 226, 0.57); 
        color: rgb(0, 0, 0);
        border: none;
        padding: 10px 20px; 
        font-size: 16px; 
        border-radius: 5px; 
        cursor: pointer; 
        }
        .button:hover {
        background-color:rgba(250, 199, 225, 0.57); 
        background: linear-gradient(to right, #ffe4ec, #f9f9f9);
        padding-top: 10px;
        }
        .navbar {
        background: linear-gradient(to right, #ff6bcb, #ffa3df);
        }
    </style>
</head>

<body>
    <!-- <nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark"> -->
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
                <div class="container">
                <a class="navbar-brand" href="#">Selamat Datang di Situs Jastip HALOLILALI</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#barang">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#home">Barang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#portfolio">Tambah Jastip</a></li>
                    <li class="nav-item"><a class="nav-link" href="#datajastip">Data Jastip</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="logout.php">logout</a>
                    </li>
                    </ul>
                </div>
                </div>
            </nav>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>

</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menin Portfolio Saytim</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- style.css -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
    <img src="assets/myphoto.jpg" alt="My Photo" width="60" height="60" class="rounded-circle">
         XOJAMBERGENOV HASILBEK
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="nav" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#about">Men haqqimda</a></li>
                <li class="nav-item"><a class="nav-link" href="#skills">Biletugin tiller</a></li>
                <li class="nav-item"><a class="nav-link" href="#projects">Prektler</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Baylanis</a></li>
            </ul>
        </div>
    </div>
    <button id="darkModeBtn">🌙 Dark Mode</button>

</nav>

<!-- HERO -->
<section class="hero d-flex align-items-center">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Assalawma aleykum hammege👋</h1>
        <p class="lead">PHP & Laravel Backend Developer</p>
        <a href="#projects" class="btn btn-light btn-lg mt-3">Bul menin Portfolio Saytim</a>
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">Men haqqimda</h2>
        <p class="text-center">
            Men Xojambergenov Hasilbek.Qaraqalpastan Mamleketlik Universitetinde 2-kurs studenti men.Dasturlewge endi kirip keldim bul menin eng birinishi saytim.Hazirde Back-end PHP di qosimsha MySQL database di uyrenip atirman keyin PHP din Laravel Framework uyreniwdi maqset qoydim.
        </p>
    </div>
</section>

<!-- SKILLS -->
<section id="skills" class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4">Biletugin tillerim</h2>
        <div class="row text-center">
            <div class="col-md-3">PHP</div>
            <div class="col-md-3">Laravel</div>
            <div class="col-md-3">MySQL</div>
            <div class="col-md-3">HTML CSS</div>
            
        </div>
    </div>
</section>

<!-- PROJECTS -->
<section id="projects" class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">Prektler</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card project-card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Login System</h5>
                        <p class="card-text">PHP + MySQL sistemaǵa kiriw hám dizimnen ótiw.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card project-card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Laravel CRUD</h5>
                        <p class="card-text">Laravel menen islengen CRUD qosımshası.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card project-card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Portfolio Website</h5>
                        <p class="card-text">Jeke juwapker portfeli.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="bg-dark text-white py-5">
    <div class="container text-center">
        <h2>Menin menen baylanis</h2>
        <p>Email: <a href="mailto:hasilbekxojambergenov1@gmail.com">hasilbekxojambergenov1@gmail.com</a></a></p>
        <p>Telegram: <a href="https://t.me/has1lbek7" target="_blank">Telegram</a></p>
    </div>
</section>

<footer class="text-center py-3">
    © 2026 has1lbek. Barlıq huqıqlar qorǵalǵan.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const btn = document.getElementById("darkModeBtn");

    btn.addEventListener("click", () => {
        document.body.classList.toggle("dark");

        if (document.body.classList.contains("dark")) {
            btn.textContent = "☀️ Light Mode";
        } else {
            btn.textContent = "🌙 Dark Mode";
        }
    });
</script>

</body>
</html>

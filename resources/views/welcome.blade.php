<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTP | Oferta Académica</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-color: #fcfcfc;
            font-family: 'Outfit', sans-serif;
        }
        .card {
            border-radius: 15px;
            transition: all 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
            transform: translateY(-5px);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">UTP<span class="text-info">.</span></a>
            <span class="navbar-text ms-auto d-none d-md-block">Oferta Académica 2026</span>
        </div>
    </nav>

    <header class="py-5 bg-light border-bottom mb-5">
        <div class="container text-center my-4">
            <h1 class="display-4 fw-bold">Nuestras <span class="text-info">Carreras</span></h1>
            <p class="lead text-secondary mx-auto" style="max-width: 700px;">
                Formación profesional con tecnología de vanguardia en la Universidad Tecnológica de Paquimé.
            </p>
        </div>
    </header>

    <main class="container mb-5">
        <div class="row g-4 justify-content-center">
            
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <img src="{{ asset('assets/img/Olce.jpg') }}" class="card-img-top" alt="OLCE" style="height: 220px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold">OLCE</h4>
                        <p class="text-muted mb-4 small">Operaciones Logísticas y Comercio Exterior. Gestión de cadenas de suministro globales.</p>
                        <a href="#" class="btn btn-outline-info btn-sm px-4">Más detalles</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <img src="{{ asset('assets/img/Agro.jpg') }}" class="card-img-top" alt="Agronomía" style="height: 220px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold">AGRONOMÍA</h4>
                        <p class="text-muted mb-4 small">Lidera el cambio en el sector agropecuario con tecnologías de precisión y conservación.</p>
                        <a href="#" class="btn btn-outline-info btn-sm px-4">Más detalles</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <img src="{{ asset('assets/img/Entornos.jpg') }}" class="card-img-top" alt="Entornos Virtuales" style="height: 220px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold">ENTORNOS</h4>
                        <p class="text-muted mb-4 small">Desarrolla ecosistemas digitales y soluciones innovadoras para la nueva economía digital.</p>
                        <a href="#" class="btn btn-outline-info btn-sm px-4">Más detalles</a>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="py-4 text-center border-top bg-white">
        <p class="text-muted small mb-0">© 2026 Universidad Tecnológica de Paquimé</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
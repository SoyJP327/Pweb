<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Landing page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
   <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body style="background:#7C6CF0;">
<script src= "{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<nav class="container py-3">
    <ul class="list-unstyled d-flex justify-content-end align-items-center gap-4 m-0">

        <li class="d-flex align-items-center gap-2">
            <img src="{{ asset('img/logo.jpg') }}" width="40">
            <b>BUSSOLA</b>
        </li>

        <li><a href="#" class="text-decoration-none text-dark">Inicio</a></li>
        <li><a href="#" class="text-decoration-none text-dark">Servicios</a></li>
        <li><a href="#" class="text-decoration-none text-dark">Acerca de</a></li>
        <li><a href="#" class="text-decoration-none text-dark">Testimonios</a></li>
        <li><a href="#" class="text-decoration-none text-dark">Clientes</a></li>
        <li><a href="#" class="text-decoration-none text-dark">Contacto</a></li>

        <li>
            <button class="btn text-white rounded-pill"
            style="background:#7A1FA2;">
            Llamar ahora
            </button>
        </li>

    </ul>
</nav>

<div class="container bg-light rounded-4 p-5">

    <div class="row align-items-center">

        <div class="col-md-6">
            <h1 class="fw-bold">El poder de <br> la asesoría</h1>
            <p class="fs-5">
                Convierte tus ideas en resultados con el respaldo de expertos
                que te acompañan en cada paso del crecimiento de tu negocio.
            </p>
            <a class="btn text-white rounded-pill px-4" style="background: #7A1FA2" href="#">Más información</a>
        </div>

        <div class="col-md-6 text-center">
            <img src="{{ asset('img/asesorias.png') }}" class="img-fluid">
        </div>

    </div>

</div>
</body>
</html>
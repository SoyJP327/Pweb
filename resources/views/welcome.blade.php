    @extends('Layouts.template')
    @section('Content')

        <div class="row row-cols-1 row-cols-md-3 mb-3 text-center">
            <div class="col">
                <div class="card mb-4 rounded-3 shadow-sm">
                    <div class="card-header py-3">
                        <h4 class="my-0 fw-normal">Verduras</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mt-3 mb-4">
                            <li>Tomate</li>
                            <li>Aguacate</li>
                            <li>Albahaca</li>
                            <li>Pepino</li>
                            <li>Cebolla</li>
                            <li>Rabanos</li>
                        </ul>
                        <button
                            type="button"
                            class="w-100 btn btn-lg btn-outline-primary"
                        >
                            Comprar Ahora
                        </button>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card mb-4 rounded-3 shadow-sm">
                    <div class="card-header py-3">
                        <h4 class="my-0 fw-normal">Miscelanea</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mt-3 mb-4">
                            <li>Refrescos</li>
                            <li>Cuidado personal</li>
                            <li>Snacks</li>
                            <li>Panaderia</li>
                            <li>Dulces</li>
                            <li>Bebidas alcoholicas</li>
                        </ul>
                        <button type="button" class="w-100 btn btn-lg btn-primary">
                            Comprar ahora
                        </button>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card mb-4 rounded-3 shadow-sm border-primary">
                    <div class="card-header py-3 text-bg-primary border-primary">
                        <h4 class="my-0 fw-normal">Carnes Frias</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mt-3 mb-4">
                            <li>Peperoni</li>
                            <li>Jamon serrano</li>
                            <li>Chorizo</li>
                            <li>Salami</li>
                        </ul>
                        <button type="button" class="w-100 btn btn-lg btn-primary">
                            Contact us
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <h2 class="display-6 text-center mb-4">Compare plans</h2>
        <div class="table-responsive">
            <table class="table text-center">
                <thead>
                <tr>
                    <th style="width: 34%"></th>
                    <th style="width: 22%">Free</th>
                    <th style="width: 22%">Pro</th>
                    <th style="width: 22%">Enterprise</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <th scope="row" class="text-start">Public</th>
                    <td>
                        <svg
                            class="bi"
                            width="24"
                            height="24"
                            role="img"
                            aria-label="Included"
                        >
                            <use xlink:href="#check"></use>
                        </svg>
                    </td>
                    <td>
                        <svg
                            class="bi"
                            width="24"
                            height="24"
                            role="img"
                            aria-label="Included"
                        >
                            <use xlink:href="#check"></use>
                        </svg>
                    </td>
                    <td>
                        <svg
                            class="bi"
                            width="24"
                            height="24"
                            role="img"
                            aria-label="Included"
                        >
                            <use xlink:href="#check"></use>
                        </svg>
                    </td>
                </tr>
                <tr>
                    <th scope="row" class="text-start">Private</th>
                    <td></td>
                    <td>
                        <svg
                            class="bi"
                            width="24"
                            height="24"
                            role="img"
                            aria-label="Included"
                        >
                            <use xlink:href="#check"></use>
                        </svg>
                    </td>
                    <td>
                        <svg
                            class="bi"
                            width="24"
                            height="24"
                            role="img"
                            aria-label="Included"
                        >
                            <use xlink:href="#check"></use>
                        </svg>
                    </td>
                </tr>
                </tbody>
                <tbody>
                <tr>
                    <th scope="row" class="text-start">Permissions</th>
                    <td>
                        <svg
                            class="bi"
                            width="24"
                            height="24"
                            role="img"
                            aria-label="Included"
                        >
                            <use xlink:href="#check"></use>
                        </svg>
                    </td>
                    <td>
                        <svg
                            class="bi"
                            width="24"
                            height="24"
                            role="img"
                            aria-label="Included"
                        >
                            <use xlink:href="#check"></use>
                        </svg>
                    </td>
                    <td>
                        <svg
                            class="bi"
                            width="24"
                            height="24"
                            role="img"
                            aria-label="Included"
                        >
                            <use xlink:href="#check"></use>
                        </svg>
                    </td>
                </tr>
                <tr>
                    <th scope="row" class="text-start">Sharing</th>
                    <td></td>
                    <td>
                        <svg
                            class="bi"
                            width="24"
                            height="24"
                            role="img"
                            aria-label="Included"
                        >
                            <use xlink:href="#check"></use>
                        </svg>
                    </td>
                    <td>
                        <svg
                            class="bi"
                            width="24"
                            height="24"
                            role="img"
                            aria-label="Included"
                        >
                            <use xlink:href="#check"></use>
                        </svg>
                    </td>
                </tr>
                <tr>
                    <th scope="row" class="text-start">Unlimited members</th>
                    <td></td>
                    <td>
                        <svg
                            class="bi"
                            width="24"
                            height="24"
                            role="img"
                            aria-label="Included"
                        >
                            <use xlink:href="#check"></use>
                        </svg>
                    </td>
                    <td>
                        <svg
                            class="bi"
                            width="24"
                            height="24"
                            role="img"
                            aria-label="Included"
                        >
                            <use xlink:href="#check"></use>
                        </svg>
                    </td>
                </tr>
                <tr>
                    <th scope="row" class="text-start">Extra security</th>
                    <td></td>
                    <td></td>
                    <td>
                        <svg
                            class="bi"
                            width="24"
                            height="24"
                            role="img"
                            aria-label="Included"
                        >
                            <use xlink:href="#check"></use>
                        </svg>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

    @endsection

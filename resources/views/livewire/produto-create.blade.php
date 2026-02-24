<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema Lanchonete</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>


    <div>
        <h1 class="mb-4">Cadastro de produtos</h1>
        <div>




            <div class="card mb-4">
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <div class="row">
                            <div class="cold-md-4">
                                <input type="text" class="form-control" wire:model="nome" placeholder="Nome">
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" wire:model="ingredientes"
                                    placeholder="Ingredientes">
                            </div>
                            <div class="col-md-3">
                                <input type="number" class="form-control" wire:model="preco" placeholder="Preço">
                            </div>
                            <div class="col-md-1">
                                <button class="btn btn-primary w-100" type="submit">
                                    Salvar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>











            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
                crossorigin="anonymous"></script>
</body>

</html>
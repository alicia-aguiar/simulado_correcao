<div class="mt-5">
            <div class="mb-3">
                <imput type= "text" wire:model.live ="search" placeholder="Pesquisar..." class="form-control">>
            </div>
            <div class="card-body">
                <div class="table-responsive">

                    <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Tipo</th>
                        <th>Quantidade</th>
                        <th>Usuario</th>
                        <th>Data Movimentacao</th>
                    </tr>
                </thead>
                <body>
                    @foreach ($produtos as $produto)
                            <tr>
                                <td>{{ $m->produto }}</td>
                                <td>{{ $m->tipo }}</td>
                                <td>{{ $m->quantidade }}</td>
                                <td>{{ $m->data_movimentacao }}</td>
                                <td>
                    @endforeach
                </body>

            </table>
    </div>
</div>

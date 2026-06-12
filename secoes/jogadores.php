<?php 
    require "orm/datasource.php"; 

    $jogadores = new JogadorRepositorio();
?>
<h2>Jogadores</h2>

<table class="table table-hover">
    <thead>
        <tr>
            <th>Id</th>
            <th>Nome</th>
            <th>Idade</th>
            <th>Posição</th>
            <th>Seleção</th>
            <th>Jogos</th>
            <th>Clube</th>
        </tr>
    </thead>

    <tbody>
<?php foreach ($jogadores->listar_todos() as $j): ?>
            <tr>
                <td><?php echo $j->id ?></td>
                <td><?php echo $j->nome ?></td>
                <td><?php echo $j->idade ?></td>
                <td><?php echo $j->posicao ?></td>
                <td><?php echo $j->selecao()->pais ?></td>
                <td><?php echo $j->jogos ?></td>
                <td><?php echo "{$j->clube()->nome} - {$j->clube()->pais}" ?></td>
            </tr>
<?php endforeach ?>
    </tbody>
</table>
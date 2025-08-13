<?php
    include_once ("../bd/conexao.php");

    $selectCategoria = "SELECT * FROM categoria";
    $conCategoria = mysqli_query($conn, $selectCategoria);

    $telaAtual = $_SESSION['tela'];

    if($telaAtual=="hoje"){
        $nomeTela = "Hoje";
    }else if($telaAtual=="novaTarefa"){
        $nomeTela = "Nova Tarefa";
    }else if($telaAtual=="caixaEntrada"){
        $nomeTela = "Caixa de Entrada";
    }else if($telaAtual=="emBreve"){
        $nomeTela = "Atividades Futuras";
    }else if($telaAtual=="categorias"){
        $nomeTela = "Categorias";
    }else if($telaAtual=="atividadeCategoria"){
        $nomeTela = "Categoria: ";

        $selectCategoriaCodigo = $selectCategoria . " WHERE codCategoria = " . $_SESSION['codCategoria'];
        $conCategoriaCodigo = mysqli_query($conn, $selectCategoriaCodigo);

        $categoriaAtual = $conCategoriaCodigo->fetch_assoc();
        $codCategoriaAtual = $categoriaAtual['codCategoria'];
        $nomeCategoriaAtual = $categoriaAtual['nomeCategoria'];

        $nomeTela = $nomeTela . $nomeCategoriaAtual;
    }
?>
<div class="menu-superior">
    <ul style="padding-right:10px; padding-top: 10px">
        <li>
            <b><?php echo $nomeTela; ?></b>
        </li>
    </ul>
</div>
<div class="menu-lateral">
    <ul class="menu">
        <a href="novaTarefa.php">
            <li class="item" <?php if($telaAtual=="novaTarefa"){ echo "id='aqui-item'"; }?>>
                Nova Tarefa
            </li>
        </a>
        <a href="caixaEntrada.php">
            <li class="item" <?php if($telaAtual=="caixaEntrada"){ echo "id='aqui-item'"; }?>>
                Caixa de Entrada
            </li>
        </a>
        <a href="hoje.php">
            <li class="item" <?php if($telaAtual=="hoje"){ echo "id='aqui-item'"; }?>>
                Hoje
            </li>
        </a>
        <a href="emBreve.php">
            <li class="item" <?php if($telaAtual=="emBreve"){ echo "id='aqui-item'"; }?>>
                Em Breve
            </li>
        </a>
        <ul>
            <a href="categorias.php">
                <li class="item" <?php if($telaAtual=="categorias"){ echo "id='aqui-item'"; }?>>
                    Categorias
                </li>
            </a>
            <?php
                while($dado = $conCategoria->fetch_array()){  
                    $codCategoria = $dado['codCategoria'];
                    $categoria = $dado['nomeCategoria'];                    
            ?>
                <a href="categorias.php?codCategoria=<?php echo $codCategoria; ?>">
                    <li class="sub-item" <?php if($telaAtual=="atividadeCategoria" && $codCategoria == $codCategoriaAtual){ echo "id='aqui-item'"; }?>>
                        <?php echo $categoria; ?>
                    </li>
                </a>
            <?php
                }
            ?>
        </ul>
    </ul>
</div>
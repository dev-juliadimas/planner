<?php
    include_once ("../bd/conexao.php");

    $_SESSION['tela']="novaTarefa";
    
    include_once("menu.php");
    include_once("head.php");

    $selectCategoria = "SELECT * FROM categoria";
    $conCategoria = mysqli_query($conn, $selectCategoria);
    $selectPrioridade = "SELECT * FROM prioridade";
    $conPrioridade = mysqli_query($conn, $selectPrioridade);

    $hoje = date('Y-m-d');

    if(!empty($_POST['prioridade'])){
        $prioridade = $_POST['prioridade'];
    }else{
        $prioridade = '3';
    }

    if(!empty($_POST['data'])){
        $data = $_POST['data'];
    }else{
        $data = $hoje;
    }

    if(!empty($_POST['form'])){
        if(empty($_POST['titulo'])){
            echo "<script>alert('Você não inseriu o TÍTULO.');</script>";

            if(!empty($_POST['titulo'])){$titulo = $_POST['titulo'];}
            if(!empty($_POST['descricao'])){$descricao = $_POST['descricao'];}
            if(!empty($_POST['data'])){
                $data = $_POST['data'];
            }else{
                $data = $hoje;
            }

            if(!empty($_POST['prioridade'])){
                $prioridade = $_POST['prioridade'];
            }else{
                $prioridade = '3';
            }

            if(!empty($_POST['categoria'])){$categoria = $_POST['categoria'];}
        }else {
            if(!empty($_POST['titulo'])){$titulo = $_POST['titulo'];}
            if(!empty($_POST['descricao'])){$descricao = $_POST['descricao'];}
            if(!empty($_POST['data'])){
                $data = $_POST['data'];
            }else{
                $data = $hoje;
            }

            if(!empty($_POST['prioridade'])){
                $prioridade = $_POST['prioridade'];
            }else{
                $prioridade = '3';
            }
            if(!empty($_POST['categoria'])){$categoria = $_POST['categoria'];}

            $insert = "INSERT INTO compromisso(
                                                nomeCompromisso, 
                                                descricaoCompromisso, 
                                                dataCompromisso, 
                                                categoriaCompromisso, 
                                                prioridadeCompromisso, 
                                                concluido) 
                                        VALUES 
                                                ('" . $titulo . "',
                                                '" . $descricao . "',
                                                '" . $data . "',
                                                '" . $categoria . "',
                                                '" . $prioridade . "',
                                                'P')";

            $conect = mysqli_query($conn, $insert);

            if($conect == 1){
                $_SESSION['tarefaAdicionada'] = 'S';
                header("Location: hoje.php");
            }
            
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
    <body>
        <br>
        <div class="tela" style="text-align:center; font-size: 20px">
            <b>NOVA TAREFA</b>
                </br></br>
            <form method="POST" action="">
                Título:  <input type="text" name="titulo" size="50" placeholder="Título" maxlength="60" value="<?php if(!empty($titulo)){ echo $titulo; }?>"/>
                    </br></br>
                Descrição: <textarea id="descricao" name="descricao" maxlength="600" placeholder="Descrição" rows="6" cols="46"><?php if(!empty($descricao)){ echo $descricao; }?></textarea>
                    </br>
                Data: <input type="date" name="data" value="<?php echo $data; ?>"/>
                Categoria:
                <select name="categoria">
                    <?php
                        while($dadoCategoria = $conCategoria->fetch_array()){ 
                            $codCategoria = $dadoCategoria['codCategoria'];
                            $nomeCategoria = $dadoCategoria['nomeCategoria'];
                    ?>
                            <option <?php if($categoria == $codCategoria){ ?> selected <?php } ?> value="<?php echo $codCategoria; ?>"><?php echo $nomeCategoria; ?></option>
                    <?php
                        }
                    ?>
                </select>
                    </br>
                Prioridade: 
                <?php
                    while($dadoPrioridade = $conPrioridade->fetch_array()){ 
                        $codPrioridade = $dadoPrioridade['codPrioridade'];
                        $nomePrioridade = "  " . $dadoPrioridade['nomePrioridade'];
                ?>
                        <input type="radio" id="<?php echo $codPrioridade; ?>" value="<?php echo $codPrioridade; ?>" name="prioridade" <?php if($prioridade == $codPrioridade){ echo "checked";}?>>
                        <?php echo $nomePrioridade; ?>
                <?php
                    }
                ?>
                <br>
                <input type="text" value="S" name="form" style="display:none"/>
                <button class="botaoTexto">
                    Salvar
                </button>
            </form>
        </div>
    </body>
</html>
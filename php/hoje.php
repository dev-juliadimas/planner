<?php
    include_once ("../bd/conexao.php");

    $_SESSION['tela']="hoje";
    if(!empty($_SESSION['tarefaAdicionada']) && $_SESSION['tarefaAdicionada'] == 'S'){
        echo "<script>alert('Tarefa Adicionada com Sucesso.');</script>";
        $_SESSION['tarefaAdicionada'] = 'N';
    }
    
    include_once("menu.php");
    include_once("head.php");
    
    $hoje = date('Y-m-d');

    $selectCompromisso = "SELECT codCompromisso,
                                 nomeCompromisso, 
                                 descricaoCompromisso, 
                                 dataCompromisso, 
                                 categoriaCompromisso,
                                 nomeCategoria, 
                                 corCategoria,
                                 prioridadeCompromisso, 
                                 nomePrioridade,
                                 concluido,
                                 nomeFeito
                            FROM compromisso
                            INNER JOIN categoria ON compromisso.categoriaCompromisso = categoria.codCategoria
                            INNER JOIN prioridade ON compromisso.prioridadeCompromisso = prioridade.codPrioridade
                            INNER JOIN feito ON compromisso.concluido = feito.codFeito
                            WHERE dataCompromisso = '" . $hoje . "' 
                              AND concluido = 'P' 
                         ORDER BY categoriaCompromisso, 
                                  prioridadeCompromisso";
    $conCompromisso = mysqli_query($conn, $selectCompromisso);
?>
<!DOCTYPE html>
<html lang="pt-br">
    <body>
        <div class="telaTarefas">
            <ul>
                <?php
                    while($dadoHoje = $conCompromisso->fetch_array()){ 
                              $codCompromisso = $dadoHoje['codCompromisso'];
                             $nomeCompromisso = $dadoHoje['nomeCompromisso'];
                        $descricaoCompromisso = $dadoHoje['descricaoCompromisso'];
                             $dataCompromisso = $dadoHoje['dataCompromisso'];
                        $categoriaCompromisso = $dadoHoje['categoriaCompromisso'];
                               $nomeCategoria = $dadoHoje['nomeCategoria'];
                                $corCategoria = $dadoHoje['corCategoria'];
                       $prioridadeCompromisso = $dadoHoje['prioridadeCompromisso'];
                              $nomePrioridade = $dadoHoje['nomePrioridade'];
                                   $concluido = $dadoHoje['concluido'];
                                   $nomeFeito = $dadoHoje['nomeFeito'];

                ?>
                
                <div class="tarefas">
                    <span class="referencia" style="background-color:<?php echo $corCategoria; ?>"></span>
                    <div class="tarefaLista">
                        <li>
                            <b>
                                <?php echo $nomeCompromisso; ?>
                            </b>
                                </br>
                            <?php echo $descricaoCompromisso; ?>
                        </li>
                <?php
                    }
                ?>
                    </div>
                </div>
            </ul>
        </div>
    </body>
</html>
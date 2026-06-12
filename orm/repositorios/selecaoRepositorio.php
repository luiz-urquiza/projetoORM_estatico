<?php
require_once "orm/repositorios/_repositorio.php";
require_once "orm/modelos/selecao.php";

/**
 *      Classe que manipula os dados que representam as seleções
 *  registrados na estrutura de dados (arquivo orm/dados/selecoes.php).
 * 
 *      Esta é uma classe derivada da superclasse Repositorio que mapeia
 *  cada registro de seleção (array associativo) em um objeto da classe Selecao
 * 
 *      Por consequência da herança da superclasse Repositorio, esta classe possui
 *  os seguintes atributos e métodos:
 *      - Atributos:
 *          * dados: a estrutua de dados definida em "orm/dados/selecoes.php"
 *          * classeModelo: define que cada registro de seleção será representada por
 *              um objeto da classe Selecao, definida em "orm/modelos/selecao.php"
 *      - Métodos:
 *          * listar_por_campo($campo, $valor): cria uma lista de objetos da classe Selecao
 *              filtrados por um campo com um determinado valor
 *          * buscar($id): retorna um objeto da classe Selecao que representa a seleção cujo
 *              id é informado no parâmetro $id
 *          * listar_todos(): retorna um array de objetos Selecao representando todas as 
 *              seleções cadastradas na estrutura de dados.
 */
class SelecaoRepositorio extends Repositorio{
    /**
     *      O construtor da classe precisa ser implementado para definir
     *  o valor do atributo dados e qual é a classe que vai ser usada
     *  como modelo por este repositório
     */
    public function __construct(){
        // Os dados apontam para o array de registros de seleções
        $this->dados = require "orm/dados/selecoes.php";

        // Utilizando a classe Selecao como modelo
        $this->classeModelo = Selecao::class;
    }
}


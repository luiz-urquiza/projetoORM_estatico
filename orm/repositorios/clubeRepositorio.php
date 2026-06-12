<?php
require_once "orm/repositorios/_repositorio.php";
require_once "orm/modelos/clube.php";

/**
 *      Classe que manipula os dados que representam os clubes
 *  registrados na estrutura de dados (arquivo orm/dados/clubes.php).
 * 
 *      Esta é uma classe derivada da superclasse Repositorio que mapeia
 *  cada registro de clube (array associativo) em um objeto da classe Clube
 * 
 *      Por consequência da herança da superclasse Repositorio, esta classe possui
 *  os seguintes atributos e métodos:
 *      - Atributos:
 *          * dados: a estrutua de dados definida em "orm/dados/clubes.php"
 *          * classeModelo: define que cada registro de clube será representado por
 *              um objeto da classe Clube, definida em "orm/modelos/clube.php"
 *      - Métodos:
 *          * listar_por_campo($campo, $valor): cria uma lista de objetos da classe Clube
 *              filtrados por um campo com um determinado valor
 *          * buscar($id): retorna um objeto da classe Clube que representa o clube cujo
 *              id é informado no parâmetro $id
 *          * listar_todos(): retorna um array de objetos Clube representando todos os 
 *              clubes cadastrados na estrutura de dados.
 */
class ClubeRepositorio extends Repositorio{

    /**
     *      O construtor da classe precisa ser implementado para definir
     *  o valor do atributo dados e qual é a classe que vai ser usada
     *  como modelo por este repositório
     */
    public function __construct(){
        // Os dados apontam para o array de registros de clubes
        $this->dados = require "orm/dados/clubes.php";

        // Utilizando a classe Clube como modelo
        $this->classeModelo = Clube::class;
    }
}
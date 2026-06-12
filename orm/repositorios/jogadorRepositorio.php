<?php
require_once "orm/repositorios/_repositorio.php";
require_once "orm/modelos/jogador.php";

/**
 *      Classe que manipula os dados que representam os jogadores
 *  registrados na estrutura de dados (arquivo orm/dados/jogadores.php).
 * 
 *      Esta é uma classe derivada da superclasse Repositorio que mapeia
 *  cada registro de jogador (array associativo) em um objeto da classe Jogador
 * 
 *      Por consequência da herança da superclasse Repositorio, esta classe possui
 *  os seguintes atributos e métodos:
 *      - Atributos:
 *          * dados: a estrutua de dados definida em "orm/dados/jogadores.php"
 *          * classeModelo: define que cada registro de jogador será representado por
 *              um objeto da classe Jogador, definida em "orm/modelos/jogador.php"
 *      - Métodos:
 *          * listar_por_campo($campo, $valor): cria uma lista de objetos da classe Jogador
 *              filtrados por um campo com um determinado valor
 *          * buscar($id): retorna um objeto da classe Jogador que representa o jogador cujo
 *              id é informado no parâmetro $id
 *          * listar_todos(): retorna um array de objetos Jogadores representando todos os 
 *              clubes cadastrados na estrutura de dados.
 */
class JogadorRepositorio extends Repositorio{
    /**
     *      O construtor da classe precisa ser implementado para definir
     *  o valor do atributo dados e qual é a classe que vai ser usada
     *  como modelo por este repositório
     */
    public function __construct(){
        // Os dados apontam para o array de registros de jogadores
        $this->dados = require "orm/dados/jogadores.php";

        // Utilizando a classe Jogador como modelo
        $this->classeModelo = Jogador::class;
    }

    /**
     *      Método que cria uma lista de jogadores que jogam em um
     *  determinado clube, passado por parâmetro
     */
    public function listar_por_clube(int $clube_id){
        /**
         *      Utiliza o método genérico listar_por_campo para gerar a lista 
         *  de jogadores que jogam em um clube
         *      - Filtro:
         *          lista de jogadores cujo campo clube_id corresponde ao id
         *          passado por parâmetro
         */
        return $this->listar_por_campo("clube_id", $clube_id);
    }

    /**
     *      Método que cria uma lista de jogadores que jogam por uma
     *  determinada selecao, passada por parâmetro
     */
    public function listar_por_selecao(int $selecao_id){
        /**
         *      Utiliza o método genérico listar_por_campo para gerar a lista 
         *  de jogadores que jogam por uma seleção
         *      - Filtro:
         *          lista de jogadores cujo campo selecao_id corresponde ao id
         *          passado por parâmetro
         */
        return $this->listar_por_campo("selecao_id", $selecao_id);
    }
}
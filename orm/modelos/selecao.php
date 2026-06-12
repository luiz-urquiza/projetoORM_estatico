<?php
require_once "orm/modelos/_modelo.php";

/**
 *      Classe que descreve um objeto que representa uma seleção, com seus campos e seus
 *  relacionamentos com a lista de jogadores
 *      A lista de atributos de uma selecaao são os campos da estrutura que define a seleção
 *      - id: id da selecao
 *      - pais: país representado pela seleção
 *      - treinador: nome do treinador da seleção
 *      - titulos: quantidade de títulos em Copa do Mundo da seleção
 *      - confederacao: confederação pela qual se classificou para a Copa do Mundo (CONMEBOL, CONCACAF, UEFA...)
 *      - continente: continente do país representado pela seleção
 */
class Selecao extends Modelo{
    protected $id;
    protected $pais;
    protected $treinador;
    protected $titulos;
    protected $confederacao;
    protected $continente;

    /**
     *      Método que representa o relacionamento entre a seleção
     *  e os jogadores do ponto de vista da Selecao
     *      - Uma seleção POSSUI MUITOS jogadores
     *      Retorna a lista de jogadores que atua na seleção representada
     *  pelo objeto instanciado.
     */
    public function jogadores(){
        // Acesso a todos os jogadores
        $jogadores = new JogadorRepositorio();

        /**
         *      O método listar_por_selecao deve estar implementado na classe
         *  JogadorRepositorio
         */
        return $jogadores->listar_por_selecao($this->id);
    }
}
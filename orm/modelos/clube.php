<?php
/**
 *      Classe que descreve um objeto que representa um clube, com seus campos e seus
 *  relacionamentos com a lista de jogadores
 *      A lista de atributos de um clube são os campos da estrutura que define o clube
 *      - id: id do clube
 *      - nome: nome do clube
 *      - cidade: cidade onde o clube manda seus jogos
 *      - pais: país do clube
 *      - liga: o campeonato nacional que o clube disputa em seu país
 */
class Clube extends Modelo{
    protected $id;
    protected $nome;
    protected $cidade;
    protected $pais;
    protected $liga;

    /**
     *      Método que representa o relacionamento entre o clube
     *  e os jogadores do ponto de vista do Clube
     *      - Um clube POSSUI MUITOS jogadores
     *      Retorna a lista de jogadores que joga no clube representado
     *  pelo objeto instanciado.
     */
    public function jogadores(): Array{
        // Acesso aos dados dos jogadores
        $jogadores = new JogadorRepositorio();

        /**
         *      O método listar_por_clube deve estar implementado na classe
         *  JogadorRepositorio
         */
        return $jogadores->listar_por_clube($this->id);
    }
}
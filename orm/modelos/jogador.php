<?php
require_once "orm/modelos/_modelo.php";

/**
 *      Classe que descreve um objeto que representa um jogador, com seus campos e seus
 *  relacionamentos com a lista de clubes e com a lista de seleções
 *      A lista de atributos de um jogador são os campos da estrutura que define o jogador
 *      - id: id do jogador
 *      - nome: nome do jogador
 *      - idade: idade do jogador
 *      - posicao: posição em que o jogador atua (goleiro, lateral...)
 *      - jogos: número de jogos disputados pela seleção do seu país
 *      - selecao_id: referência para a seleção em que ele joga
 *      - clube_id: referência para o clube em que ele atua
 */
class Jogador extends Modelo{
    protected $id;
    protected $nome;
    protected $idade;
    protected $posicao;
    protected $jogos;
    protected $selecao_id;
    protected $clube_id;

    /**     
     *      Método que representa o relacionamento do jogador com a seleção que
     *  ele representa do ponto de vista do jogador
     *      - Um jogador PERTENCE A uma selecao
     *      Este método retorna um objeto da classe Selecao que representa a seleção
     *  associada ao jogador
     */
    public function selecao(): ?Selecao{
        $selecoes = new SelecaoRepositorio();

        // Busca a seleção indicada pelo campo selecao_id do jogador
        return $selecoes->buscar($this->selecao_id);
    }

    /**     
     *      Método que representa o relacionamento do jogador com o clube que
     *  em que ele joga do ponto de vista do jogador
     *      - Um jogador PERTENCE A um clube
     *      Este método retorna um objeto da classe Clube que representa a clube
     *  associado ao jogador
     */
    public function clube(): ?Clube{
        $clubes = new ClubeRepositorio();

        // Busca o clube representado pelo campo clube_id do jogador
        return $clubes->buscar($this->clube_id);
    }
}
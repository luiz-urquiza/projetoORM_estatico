<?php
/**
 *      Classe usada como base para definir um modelo de objeto. Um objeto modelo
 *  representa uma entidade registrada na base de dados: um jogador, um clube ou 
 *  uma seleção.
 * 
 *      Cada modelo específico (subclasse) define seus próprios atributos de 
 *  entidade. Esta superclasse define apenas os métodos comuns entre todos os 
 *  modelos que serão criados.
 */
abstract class Modelo{
    /**
     *      Construtor da classe que recebe como parâmetro um array associativo
     *  com os dados de uma entidade e o transforma em um objeto.
     *      Os campos contidos no array associativo são utilizados para preencher
     *  os atributos do objeto modelo
     */
    public function __construct(Array $c){
        foreach ($c as $campo => $valor){
            $this->$campo = $valor;
        }
    }

    /**
     *      Método que implementa os getters da classe Modelo
     */
    public function __get($chave){
        return $this->$chave;
    }
}
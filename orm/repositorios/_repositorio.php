<?php
/**
 *      Classe abstrata que serve de base para definição de subclasses que manipulas
 *  as estruturas de dados estáticas (jogadores, seleções e clubes).
 * 
 *      Ela define atributos comuns às subclasses (dados e classeModelo) e métodos com
 *  funcionalidades que todo repositório deve executar
 *      - buscar um registro pelo id
 *      - criar uma lista contendo todos os registros da estrutura de dados representada
 */
abstract class Repositorio{
    // Um conjunto de arrays associativos contendo todos os dados registrados
    protected Array $dados;
    // A classe que modela um objeto que representa um registro da estrutura de dados
    protected mixed $classeModelo;

    /**
     *      Garantia de que todas a subclasses devem especializar seu método construtor
     *  para setar a estrutura de dados e a classe modelo
     */
    public abstract function __construct();

    /**
     *      Método genérico que ajuda a criar listas filtradas por um determinado campo.
     *  Este método pode ser reutilizado para criar outros métodos específicos nas subclasses
     */
    protected function listar_por_campo(String $campo, mixed $valor): array{
        $lista = array();
            foreach ($this->dados as $e){
                if ($e[$campo] == $valor){
                    $lista[] = new $this->classeModelo($e);
                }
            }
            return $lista;
    }

    /**
     *      Procura na estrutura de dados o registro correspondente ao id informado.
     *      - Caso o registro seja encontrado, retorna o objeto que o representa
     *      - Caso contrário, retorna null
     */
    public function buscar($id): mixed{
        foreach($this->dados as $e){
            if ($e["id"] == $id){
                return new $this->classeModelo($e);
            }
        }
        return null;
    }

    /**
     *      Retorna uma lista de objetos contendo todos os dados da estrutura de dados
     */
    public function listar_todos(): Array{
        $lista = array();

        foreach ($this->dados as $e){
            $lista[] = new $this->classeModelo($e);
        }

        return $lista;
    }
}
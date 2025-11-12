<?php
class Automovel {
    private $conn;
    private $table_name = "automoveis";

    public $id;
    public $nome;
    public $descricao;
    public $preco;
    public $categoria_id;
    public $categoria_nome;

    public function __construct($db){
        $this->conn = $db;
    }

    // Ler todos os automóveis
    function read(){
        $query = "SELECT
                    c.nome as categoria_nome, a.id, a.nome, a.descricao, a.preco, a.categoria_id
                FROM
                    " . $this->table_name . " a
                    LEFT JOIN categorias c
                    ON a.categoria_id = c.id
                ORDER BY
                    a.nome ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // Criar automóvel
    function create(){
        $query = "INSERT INTO " . $this->table_name . "
                  SET nome=:nome, preco=:preco, descricao=:descricao, categoria_id=:categoria_id";

        $stmt = $this->conn->prepare($query);

        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->preco = htmlspecialchars(strip_tags($this->preco));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));
        $this->categoria_id = htmlspecialchars(strip_tags($this->categoria_id));

        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":preco", $this->preco);
        $stmt->bindParam(":descricao", $this->descricao);
        $stmt->bindParam(":categoria_id", $this->categoria_id);

        return $stmt->execute();
    }

    // Ler automóvel único
    function readOne(){
        $query = "SELECT
                    c.nome as categoria_nome, a.id, a.nome, a.descricao, a.preco, a.categoria_id
                FROM
                    " . $this->table_name . " a
                    LEFT JOIN categorias c
                    ON a.categoria_id = c.id
                WHERE
                    a.id = ?
                LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row){
            $this->nome = $row["nome"];
            $this->descricao = $row["descricao"];
            $this->preco = $row["preco"];
            $this->categoria_id = $row["categoria_id"];
            $this->categoria_nome = $row["categoria_nome"];
        }
    }

    // Atualizar automóvel
    function update(){
        $query = "UPDATE " . $this->table_name . "
                  SET nome = :nome, preco = :preco, descricao = :descricao, categoria_id = :categoria_id
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->preco = htmlspecialchars(strip_tags($this->preco));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));
        $this->categoria_id = htmlspecialchars(strip_tags($this->categoria_id));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":preco", $this->preco);
        $stmt->bindParam(":descricao", $this->descricao);
        $stmt->bindParam(":categoria_id", $this->categoria_id);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    // Deletar automóvel
    function delete(){
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);
        return $stmt->execute();
    }
}
?>

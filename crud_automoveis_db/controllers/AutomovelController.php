<?php
require_once __DIR__ . '/../models/Automovel.php';
require_once __DIR__ . '/../config/database.php';

class AutomovelController {
    private $conn;
    private $automovel;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->automovel = new Automovel($this->conn);
    }

    // Mostrar todos os automóveis
    public function index() {
        $stmt = $this->automovel->read();
        return $stmt;
    }

    // Mostrar um automóvel específico
    public function show($id) {
        $this->automovel->id = $id;
        $this->automovel->readOne();
        return $this->automovel;
    }

    // Criar um novo automóvel
    public function create($data) {
        $this->automovel->nome = $data['nome'];
        $this->automovel->descricao = $data['descricao'];
        $this->automovel->preco = $data['preco'];
        $this->automovel->categoria_id = $data['categoria_id'];

        if ($this->automovel->create()) {
            return true;
        }
        return false;
    }

    // Atualizar um automóvel existente
    public function update($id, $data) {
        $this->automovel->id = $id;
        $this->automovel->nome = $data['nome'];
        $this->automovel->descricao = $data['descricao'];
        $this->automovel->preco = $data['preco'];
        $this->automovel->categoria_id = $data['categoria_id'];

        if ($this->automovel->update()) {
            return true;
        }
        return false;
    }

    // Excluir automóvel
    public function delete($id) {
        $this->automovel->id = $id;
        if ($this->automovel->delete()) {
            return true;
        }
        return false;
    }
}
?>

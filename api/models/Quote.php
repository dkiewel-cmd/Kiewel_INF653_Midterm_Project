<?php
class Quote {
    private $conn;
    private $table = 'quotes';

    public $id;
    public $quote;
    public $author_id;
    public $category_id;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read($id = null, $author_id = null, $category_id = null) {
        $query = "SELECT q.id, q.quote, a.author, c.category 
                  FROM " . $this->table . " q
                  JOIN authors a ON q.author_id = a.id
                  JOIN categories c ON q.category_id = c.id
                  WHERE 1=1";
        
        $params = [];
        if($id) { $query .= " AND q.id = ?"; $params[] = $id; }
        if($author_id) { $query .= " AND q.author_id = ?"; $params[] = $author_id; }
        if($category_id) { $query .= " AND q.category_id = ?"; $params[] = $category_id; }

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " (quote, author_id, category_id) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        if($stmt->execute([$this->quote, $this->author_id, $this->category_id])) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }
    
    public function update() {
        $query = "UPDATE " . $this->table . " SET quote = ?, author_id = ?, category_id = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$this->quote, $this->author_id, $this->category_id, $this->id]);
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$this->id]);
    }

}
?>

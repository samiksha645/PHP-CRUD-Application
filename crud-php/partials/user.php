<?php
require_once 'database.php';

class User extends Database {

    protected $tableName = "usertable";

    //ADD USER 
    public function add($data) {
        if (empty($data)) {
            return false;
        }

        $fields = [];
        $placeholders = [];

        foreach ($data as $field => $value) {
            $fields[] = $field;
            $placeholders[] = ':' . $field;
        }

        $sql = "INSERT INTO {$this->tableName} (" . implode(',', $fields) . ")
                VALUES (" . implode(',', $placeholders) . ")";

        $stmt = $this->conn->prepare($sql);

        try {
            $this->conn->beginTransaction();
            $stmt->execute($data);
            $lastId = $this->conn->lastInsertId();
            $this->conn->commit();
            return $lastId;
        } catch (PDOException $e) {
            $this->conn->rollback();
            return false;
        }
    }

    // GET MULTIPLE ROWS (PAGINATION) 
    public function getRows($start = 0, $limit = 4) {
        $sql = "SELECT * FROM {$this->tableName}
                ORDER BY id DESC
                LIMIT :start, :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //   GET SINGLE USER (BY ID)
    public function getUserById($id) {
        $sql = "SELECT * FROM {$this->tableName} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // GET SINGLE ROW 
    public function getRow($field, $value) {
        $sql = "SELECT * FROM {$this->tableName} WHERE {$field} = :value";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['value' => $value]);

        return ($stmt->rowCount() > 0)
            ? $stmt->fetch(PDO::FETCH_ASSOC)
            : [];
    }

    // COUNT ROWS
    public function getCount() {
        $sql = "SELECT COUNT(*) AS total FROM {$this->tableName}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    //  UPLOAD PHOTO 
    public function uploadPhoto($file) {
    if (empty($file) || $file['error'] !== 0) {
        return false;
    }

    $allowedExt = ['jpg', 'jpeg', 'png','jfif'];
    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileTmp  = $file['tmp_name'];

    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt)) {
        return false;
    }

    if ($fileSize > 2 * 1024 * 1024) {
        return false;
    }

    $newName = md5(time() . $fileName) . '.' . $ext;

    $uploadDir = dirname(__DIR__) . '/uploads/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (move_uploaded_file($fileTmp, $uploadDir . $newName)) {
        return $newName;
    }

    return false;
    }

    // function to update user
    public function update($data, $id) {
    if (!is_array($data) || empty($data)) {
        return false;
    }

    $fields = [];
    foreach ($data as $field => $value) {
        $fields[] = "{$field} = :{$field}";
    }

    $sql = "UPDATE {$this->tableName} 
            SET " . implode(', ', $fields) . " 
            WHERE id = :id";

    $stmt = $this->conn->prepare($sql);

    $data['id'] = $id;
    $stmt->execute($data);


    return $stmt->rowCount(); 
}

// Function to delete user
    public function deleteuser($id) {
        $sql = "DELETE FROM {$this->tableName} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        try {
            $stmt->execute([':id' => $id]);
            if ($stmt->rowCount() > 0) {
                return true;  
            }
            return false;  
        } catch (PDOException $e) {
            error_log("Delete user error: " . $e->getMessage());
            return false;  
        }
        }

// function to search user
public function searchuser($searchText, $start = 0, $limit = null) {
    $sql = "SELECT * FROM {$this->tableName}
            WHERE name LIKE :search
            ORDER BY id DESC";

    if ($limit !== null) {
        $sql .= " LIMIT {$start}, {$limit}";
    }

    $stmt = $this->conn->prepare($sql);

    $stmt->execute([
        ':search' => '%' . $searchText . '%'  
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}

<?php 

class Database 
{
    private $host = __DIR__ . DIRECTORY_SEPARATOR . 'db' . DIRECTORY_SEPARATOR . 'Guest.sqlite';
    private $user = ''; 
    private $pswd = ''; 

    public function getConnexion()
    {
        try {
            return new PDO('sqlite:' .  $this->host, $this->user, $this->pswd);
        } catch (PDOException $e) {
            die('error: ' . $e->getMessage());
        }
    }

    public function create (string $name, string $firstname, string $province, string $region, string $district, string $fokontany, string $place, int $tel, int $total, int $cotisation, string $other, string $remark)
    {
        $query = $this->getConnexion()->prepare("INSERT INTO guests (name, firstname, province, region, district, fokontany, place, tel, total, cotisation, other, remark) 
                                                VALUES (:name, :firstname, :province, :region, :district, :fokontany, :place, :tel, :total, :cotisation, :other, :remark)");
        return $query->execute([
            'name' => $name,
            'firstname' => $firstname, 
            'province' => $province,
            'region' => $region,
            'district' => $district, 
            'fokontany' => $fokontany,
            'place' => $place,
            'tel' => $tel, 
            'total' => $total,
            'cotisation' => $cotisation,
            'other' => $other, 
            'remark' => $remark
        ]);
    } 

    public function read() 
    {
       return  $this->getConnexion()->query("SELECT * FROM guests ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countGuests(): int
    {
        return (int)$this->getConnexion()->query("SELECT COUNT(id) AS count FROM guests")->fetch()[0]; 
    }

    public function getSingleguest(int $id){
        $query = $this->getConnexion()->prepare("SELECT * FROM guests WHERE id = :id"); 
        $query->execute(['id' => $id]); 
        return json_encode($query->fetch(PDO::FETCH_OBJ)); 
    }

    public function updateGuest(int $id, string $name, string $firstname, string $province, string $region, string $district, string $fokontany, string $place, string $tel, int $total, int $cotisation, string $other, string $remark)
    {
        $sql = "UPDATE guests 
                SET name = :name, firstname = :firstname, province = :province, region = :region, district = :district, fokontany = :fokontany, place = :place , tel = :tel , total = :total , cotisation = :cotisation , other = :other , remark = :remark  
                WHERE id = :id";
                // :name, :firstname, :province, :region, :district, :fokontany, :place, :tel, :total, :cotisation, :other, :remark

        $stmt = $this->getConnexion()->prepare($sql);

        return $stmt->execute([
            ':name' => $name,
            ':firstname' => $firstname,
            ':province' => $province,
            ':region' => $region,
            ':district' => $district,
            ':fokontany' => $fokontany,
            ':place' => $place,
            ':tel' => $tel,
            ':total' => $total,
            ':cotisation' => $cotisation,
            ':other' => $other,
            ':remark' => $remark,
            ':id' => $id
        ]);
    }

    // Dans model.php
    public function deleteGuest(int $id)
    {
        $sql = "DELETE FROM guests WHERE id = :id";
        $stmt = $this->getConnexion()->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        // Retourne le nombre de lignes supprimées (0 ou 1)
        return $stmt->rowCount(); 
}

}  



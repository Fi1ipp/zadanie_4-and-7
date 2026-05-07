<?php
define('__ROOT__', dirname(dirname(__FILE__)));
require_once(__ROOT__.'/db/Database.php');

class QnA extends Database{

    public function insertQnA(){
        try {
            $data = json_decode(file_get_contents(__ROOT__.'/data/datas.json'), true);
            $otazky = $data["otazky"];
            $odpovede = $data["odpovede"];
            $this->conn->beginTransaction();

            $sql = "INSERT INTO qna (otazka, odpoved) VALUES (:otazka, :odpoved)";
            $statement = $this->conn->prepare($sql);

            for ($i = 0; $i < 3; $i++) {
                $statement->bindParam(':otazka', $otazky[$i]);
                $statement->bindParam(':odpoved', $odpovede[$i]);
                $statement->execute();
            }
            $this->conn->commit();
            echo "Dáta boli vložené";
        } catch (Exception $e) {
            echo "Chyba pri vkladaní dát do databázy: " . $e->getMessage();
            $this->conn->rollback(); 
        } finally {
            $this->conn = null;
        }
    }

    public function displayQnA(){
        try {
            $this->connect();
            
            $sql = "SELECT * FROM qna";
            $statement = $this->conn->prepare($sql);
            $statement->execute();

            $results = $statement->fetchAll(PDO::FETCH_ASSOC);

            foreach ($results as $row) {
                echo "<div class="."accordion".">";
                echo    "<div class="."question".">". $row["otazka"] ."</div>";
                echo    "<div class="."answer".">". $row["odpoved"] ."</div>";
                echo "</div>";
            }
        } catch (Exception $e) {
            echo "Chyba pri vypisovaní dát: " . $e->getMessage();
            $this->conn->rollback(); 
        } finally {
            $this->conn = null;
        }


    }

}
?>


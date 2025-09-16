<?php
    function saveNote(array $note): void {
        try {
            $request = "INSERT INTO note(title, content, created_at, id_users) VALUES(?,?,NOW(),?)";
            
            $req = connectBDD()->prepare($request);
            
            $req->bindParam(1, $note["title"], PDO::PARAM_STR);
            $req->bindParam(2, $note["content"], PDO::PARAM_STR);
            $req->bindParam(3, $note["idUser"], PDO::PARAM_INT);
            
            $req->execute();
        } catch(Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
    
    function findAllNote(int $idUser): array {
        try {
            $request = "SELECT n.id_note, n.title, n.content, n.created_at, u.id_users FROM note AS n
            INNER JOIN users AS u ON n.id_users = u.id_users WHERE n.id_users = ? ORDER BY n.created_at";
            
            $req = connectBDD()->prepare($request);
            
            $req->bindParam(1, $idUser, PDO::PARAM_INT);
            
            $req->execute();
            
            return $req->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
?>

<?php
require_once 'Database.php';
    class Personnel{
        private $table;
        private $id;
        private $bd;

        public function __construct(){
            $this->bd=new Database();
            $this->table="personnel";
            $this->id="id";
        }

        public function createUpdate($nom, $prenom, $email, $sexe, $telephone, $mdp, $role, $id=null){
            //Ajout
            if($id==null){
                $sql="INSERT INTO ".$this->table." SET nom=:n, sexe=:sexe, prenom=:prn, email=:mail, telephone=:tel, mdp=:mdp, role=:role";
                $params=[
                    ':n'=>$nom,
                    ':mail'=>$email,
                    ':tel'=>$telephone,
                    ':role'=>$role,
                    ':prn'=>$prenom,
                    ':mdp'=>$mdp,
                    ':sexe'=>$sexe
                ];
                $res=$this->bd->insertion($sql, $params);
                return $res;
            }else{
                $sql="UPDATE ".$this->table." SET nom=:n, sexe=:sexe, prenom=:prn, email=:mail, telephone=:tel, mdp=:mdp, role=:role WHERE id=:id";
                $params=[
                    ':n'=>$nom,
                    ':mail'=>$email,
                    ':tel'=>$telephone,
                    ':role'=>$role,
                    ':prn'=>$prenom,
                    ':id'=>$id,
                    ':mdp'=>$mdp,
                    ':sexe'=>$sexe
                ];
                $res=$this->bd->query($sql, $params);
                return $res;
            }
        }

        public function find($id=null){
            if($id==null){
                $sql="SELECT * FROM ".$this->table;
                $req=$this->bd->query($sql);
                $res=$this->bd->recover($req, false);
                return $res;
            }else{
                $sql="SELECT * FROM ".$this->table." WHERE id=:id";
                $params=[':id'=>$id];
                $req=$this->bd->query($sql, $params);
                $res=$this->bd->recover($req);
                return $res;
            }
        }
        public function delete($id){
            $sql="DELETE FROM ".$this->table." WHERE id=:id";
            $params=[':id'=>$id];
            $res=$this->bd->query($sql, $params);
            return $res;
        }
        public function findByRole($role){
            $sql="SELECT * FROM ".$this->table." WHERE role=:role";
            $params=[':role'=>$role];
            $req=$this->bd->query($sql, $params);
            $res=$this->bd->recover($req, false);
            return $res;
        }
        public function findByEmail($email){
            $sql="SELECT * FROM ".$this->table." WHERE email=:email";
            $params=[':email'=>$email];
            $req=$this->bd->query($sql, $params);
            $res=$this->bd->recover($req);
            return $res;
        }
        public function savePersonnelPhoto($id, $photoPath){
            $sql="UPDATE ".$this->table." SET photo=:photo WHERE id=:id";
            $params=[
                ':photo'=>$photoPath,
                ':id'=>$id
            ];
            $res=$this->bd->query($sql, $params);
            return $res;
        }
        public function changePassword($id, $newPassword){
            $sql="UPDATE ".$this->table." SET password=:password WHERE id=:id";
            $params=[
                ':password'=>$newPassword,
                ':id'=>$id
            ];
            $res=$this->bd->query($sql, $params);
            return $res;
        }
        public function getPersonnelCount(){
            $sql="SELECT COUNT(*) as count FROM ".$this->table;
            $req=$this->bd->query($sql);
            $res=$this->bd->recover($req);
            return $res->count;
        }
        public function logout(){
            session_start();
            session_unset();
            session_destroy();
            header("Location: ../login.php");
            exit;
        }


    }
?>
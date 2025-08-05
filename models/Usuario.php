<?php 
    class Usuario extends Conectar{

        public function login(){
            $conectar=parent::conexion();
            parent::set_names();
            if(isset($_POST["enviar"])){
                $username = $_POST["usu_username"];
                $pass   = $_POST["usu_password"];
                if(empty($username) and empty($password)){
                    header("Location:".Conectar::ruta()."index.php?m=2");
                }else{
                    $sql = "SELECT * FROM `tm_usuario` WHERE `usu_username`=? and `usu_password`=? and `usu_estado`=1";
                    $stmt=$conectar->prepare($sql);
                    $stmt->bindValue(1,$username);
                    $stmt->bindValue(2, $pass);
                    $stmt->execute();
                    $resultado = $stmt->fetch();
                    if(is_array($resultado) and count($resultado)>0){
                        $_SESSION["usu_id"]=$resultado["usu_id"];
                        $_SESSION["usu_nombre"]=$resultado["usu_nombre"];
                        $_SESSION["usu_apellido"]=$resultado["usu_apellido"];
                        header("Location:".Conectar::ruta()."view/home/");
                        exit();
                    }else{
                        header("Location:".Conectar::ruta()."index.php?m=1");
                        exit();
                    }
                }
            }
        }
    }

?>
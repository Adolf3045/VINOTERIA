<?php
class Model
{
    var $db = "baseb";
    var $server = "127.0.0.1";//localhost
    var $user = "root";
    var $pass = "";
    var $con;//conexion
    function __construct()
    {
        //se genera la conexion
        try {
            $this->con = new mysqli(
                $this->server,
                $this->user,
                $this->pass,
                $this->db
            );
            // echo ":) db";
        } catch (mysqli_sql_exception $e) {
            echo ":( db";

        }
    }
    function guardarComentario($REQ)
    {
        $cadsql = "insert into comentarios(email,comentario) 
        values ('" . $REQ['email'] . "','" . $REQ['coment']
            . "')";

        try {
            $this->con->query($cadsql);
        } catch (mysqli_sql_exception $e) {
            echo "Error al guardar";
        }

    }

    function select($aut)
    {
        $sql = "SELECT * from usuarios where usuario='" . $aut['user'] . "' and contrasena='" . $aut['pass'] . "'";
        try {
            $registros = $this->con->query($sql);
            return $registros;
        } catch (Exception $e) {
            echo "error al buscar";
        }
    }

    function guardarproducto($REQ)
    {

        $p = $this->con->real_escape_string($REQ['producto']);
        $i = $this->con->real_escape_string($REQ['imagen']);
        $pr= (float)$REQ['precio'];
        $c = $this->con->real_escape_string($REQ['categoria']);
        $s = (int)$REQ['stock'];

        $sql = "INSERT INTO productos
                (producto, imagen, precio, categoria, stock)
                VALUES
                ('{$p}','{$i}',{$pr},'{$c}',{$s})";
        return $this->con->query($sql);
    }

    function listarproducto($search = '', $limit = 5, $offset = 0)
    {
        // 1) Escape de la búsqueda
        $esc = $this->con->real_escape_string($search);
        
        // 2) Construcción del WHERE
        $where = '';
        if ($esc !== '') {
            $where = " WHERE producto LIKE '%{$esc}%' OR categoria LIKE '%{$esc}%'";
        }
    
        // 3) Total de registros
        $sqlTotal = "SELECT COUNT(*) AS t FROM productos{$where}";
        $resT = $this->con->query($sqlTotal) or die("Error COUNT: " . $this->con->error);
        $rowT = $resT->fetch_assoc();
        $total = (int)$rowT['t'];
    
        // 4) Consulta paginada
        $sql = "
            SELECT *
              FROM productos
             {$where}
             ORDER BY id DESC
             LIMIT {$limit} OFFSET {$offset}
        ";
        $data = $this->con->query($sql) or die("Error LIST: " . $this->con->error);
    
        // 5) Devolvemos datos y total
        return [
            'data'  => $data,
            'total' => $total
        ];
    }
    

    function editarproducto($REQ)
    {
        $id = (int)$REQ['id'];
        $p  = $this->con->real_escape_string($REQ['producto']);
        $i  = $this->con->real_escape_string($REQ['imagen']);
        $pr = (float)$REQ['precio'];
        $c  = $this->con->real_escape_string($REQ['categoria']);
        $s  = (int)$REQ['stock'];

        $sql = "UPDATE productos SET
                    producto='{$p}',
                    imagen='{$i}',
                    precio={$pr},
                    categoria='{$c}',
                    stock={$s}
                WHERE id={$id}";
        return $this->con->query($sql);
    }

    function busquedaproducto($id)
    {
        $i = (int)$id;
        return $this->con
            ->query("SELECT * FROM productos WHERE id={$i}");
    }

    function eliminarproducto($id)
     {
        $i = (int)$id;
        return $this->con
            ->query("DELETE FROM productos WHERE id={$i}");
    }

    //Usuarios
    public function guardarusuario($REQ) {
        $u    = $this->con->real_escape_string($REQ['usuario']);
        $p    = $this->con->real_escape_string($REQ['contra']);
        // Validamos role: solo 'admin' o 'user'
        $role = in_array($REQ['role'] ?? '', ['admin','user'])
              ? $REQ['role'] : 'user';
    
        $sql = "
          INSERT INTO usuarios (usuario, contrasena, role)
          VALUES ('{$u}','{$p}','{$role}')
        ";
        return $this->con->query($sql);
    }
    

    public function listarusuario() {
        return $this->con->query("SELECT id, usuario, role FROM usuarios");
    }


     public function busquedausuario($id) {
        $i = (int)$id;
        return $this->con->query("SELECT id, usuario, contrasena, role FROM usuarios WHERE id={$i}");
    }

    public function editarusuario($REQ) {
        $id   = (int)$REQ['id'];
        $u    = $this->con->real_escape_string($REQ['usuario']);
        $p    = $this->con->real_escape_string($REQ['contra']);
        $role = in_array($REQ['role'] ?? '', ['admin','user'])
              ? $REQ['role'] : 'user';
    
        $sql = "
          UPDATE usuarios SET
            usuario='{$u}',
            contrasena='{$p}',
            role='{$role}'
          WHERE id={$id}
        ";
        return $this->con->query($sql);
    }

    function eliminarusuario($id)
    {
        $sql = "DELETE from usuarios where id='" . $id . "'";
        try {
            return $this->con->query($sql);
        } catch (mysqli_sql_exception $e) {
            echo "error al eliminar";
        }
    }

}
?>
<?php
require_once __DIR__ . '/../conexion.php';

try {
  // Conecta con la base de datos
  $conexion = getConexion();

  // Inicializa variables
  $modo = "";
  $IDUsuario = 0;
  $IDRol = 0;
  $Nombre = "";
  $ApellidoPaterno = "";
  $ApellidoMaterno = "";
  $Email = "";
  $Contrasenia = "";
  $Telefono = 0;
  $BitActivo = 0;
  $resultadoConsulta = "";
  $error = "";

  //=====================================================================================================================================================
  //Validamos operacion UPDATE O DELETE
  //=====================================================================================================================================================
  if (isset($_GET['id']) and isset($_GET['modo'])) {
    $ID = $_GET['id'];
    $modo = $_GET['modo'];
    switch ($modo) {
      // ============ Asigna variables para llenar formulario UPDATE ================
      case "actualizar":
        $resultado = $conexion->query("SELECT IDUsuario, IDRol, Nombre, ApellidoPaterno, ApellidoMaterno, Email, Contrasenia, Telefono, BitActivo FROM usuario WHERE IDUsuario = $ID");
        foreach ($resultado as $res) {
          $IDUsuario = $res['IDUsuario'];
          $IDRol = $res['IDRol'];
          $Nombre = $res['Nombre'];
          $ApellidoPaterno = $res['ApellidoPaterno'];
          $ApellidoMaterno = $res['ApellidoMaterno'];
          $Email = $res['Email'];
          $Contrasenia = $res['Contrasenia'];
          $Telefono = $res['Telefono'];
          $BitActivo = $res['BitActivo'];
        }
        break;
      // ======================= Elimina en la base de datos =========================
      case "eliminar":
        try {
          $sql = "DELETE FROM usuario WHERE IDUsuario = ?";
          $stmt = $conexion->prepare($sql);
          $stmt->execute([$ID]);
          $resultadoConsulta = "delete exitoso";
        } catch (PDOException $e) {
          $resultadoConsulta = "delete fallido";
          $error = "Error: " . $e->getMessage();
        }
        break;
      default:
    }
  } else {
    $modo = "insertar";
  }

  //=====================================================================================================================================================
  // INSERT usuario
  //=====================================================================================================================================================
  if (isset($_POST['btnInsertarUsuario'])) {
    try {
      $IDRol = $_POST['IDRol'];
      $nombre = $_POST['nombre'];
      $apellidoPaterno = $_POST['apellidoPaterno'];
      $apellidoMaterno = $_POST['apellidoMaterno'];
      $email = $_POST['email'];
      $contrasenia = $_POST['contrasenia'];
      $telefono = $_POST['telefono'];

      //---------------------------- Inserta en la base de datos ----------------------------
      $sql = "INSERT INTO usuario (IDRol, Nombre, ApellidoPaterno, ApellidoMaterno, Email, Contrasenia, Telefono, BitActivo)
                              VALUES (?, ?, ?, ?, ?, ?, ?, 1)";

      $stmt = $conexion->prepare($sql);
      $resultado = $stmt->execute([$IDRol, $nombre, $apellidoPaterno, $apellidoMaterno, $email, $contrasenia, $telefono]);
      $ultimoID = $conexion->lastInsertId();

      $resultadoConsulta = "insert exitoso";
    } catch (PDOException $e) {
      $resultadoConsulta = "insert fallido";
      $error = "Error: " . $e->getMessage();
    }

    $modo = "insertar";
    $IDUsuario = 0;
    $IDRol = 0;
    $Nombre = "";
    $ApellidoPaterno = "";
    $ApellidoMaterno = "";
    $Email = "";
    $Contrasenia = "";
    $Telefono = 0;
    $BitActivo = 0;
  }

  //=====================================================================================================================================================
  // UPDATE usuario
  //=====================================================================================================================================================

  if (isset($_POST['btnActualizarUsuario'])) {
    try {
      $IDRol = $_POST['IDRol'];
      $nombre = $_POST['nombre'];
      $apellidoPaterno = $_POST['apellidoPaterno'];
      $apellidoMaterno = $_POST['apellidoMaterno'];
      $email = $_POST['email'];
      $contrasenia = $_POST['contrasenia'];
      $telefono = $_POST['telefono'];

      //---------------------------- UPDATE en la base de datos ----------------------------
      $sql = "UPDATE usuario 
      SET IDRol = ?, 
          Nombre = ?, 
          ApellidoPaterno = ?, 
          ApellidoMaterno = ?, 
          Email = ?, 
          Contrasenia = ?, 
          Telefono = ?
      WHERE IDUsuario = ?";

      $stmt = $conexion->prepare($sql);
      $resultado = $stmt->execute([
        $IDRol,
        $nombre,
        $apellidoPaterno,
        $apellidoMaterno,
        $email,
        $contrasenia,
        $telefono,
        $IDUsuario // Este debe venir del formulario o de la URL
      ]);

      $ultimoID = $conexion->lastInsertId();
      $resultado = $conexion->query("SELECT IDUsuario,IDRol,Nombre,ApellidoPaterno,ApellidoMaterno,Email,Contrasenia,Telefono FROM usuario where IDUsuario = $ultimoID");

      $resultadoConsulta = "update exitoso";
    } catch (PDOException $e) {
      $resultadoConsulta = "update fallido";
      $error = "Error: " . $e->getMessage();
    }

    $modo = "insertar";
    $IDUsuario = 0;
    $IDRol = 0;
    $Nombre = "";
    $ApellidoPaterno = "";
    $ApellidoMaterno = "";
    $Email = "";
    $Contrasenia = "";
    $Telefono = 0;
    $BitActivo = 0;
  }
} catch (PDOException $e) { //Mostrar error
  echo "Error: " . $e->getMessage();
}

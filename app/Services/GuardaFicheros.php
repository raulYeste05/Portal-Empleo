<?php
namespace App\Services;

use App\Repositories\DataBaseConnection;
use Exception;

class GuardaFicheros {
    private $db;

    public function __construct() {
        $this->db = (new DataBaseConnection())->getConnection();
    }

    // Guarda el CV del alumno y actualiza la ruta en BD.

    public function guardarCv(int $idAlumno, array $archivo): string {
        try {
            if (empty($archivo['tmp_name'])) {
                throw new Exception("No se recibió archivo de CV.");
            }

            $carpeta = __DIR__ . '/../../public/Documentos/';
            if (!file_exists($carpeta)) mkdir($carpeta, 0777, true);

            $nombreArchivo = "CV" . $idAlumno . ".pdf";
            $rutaDestino = $carpeta . $nombreArchivo;

            if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
            throw new Exception("Error al mover el archivo PDF.");
            }


            $stmt = $this->db->prepare("UPDATE alumno SET cv = :cv WHERE id_alumno = :id");
            $stmt->execute([':cv' => $nombreArchivo, ':id' => $idAlumno]);


            return $nombreArchivo;
        } catch (Exception $e) {
            throw new Exception("Error al guardar CV: " . $e->getMessage());
        }
    }

    public function guardarFoto(int $idAlumno, array $archivo): string {
    try {
        if (empty($archivo['tmp_name'])) {
            throw new Exception("No se recibió archivo de imagen.");
        }

        $carpeta = __DIR__ . '/../../public/Imagenes/';
        if (!file_exists($carpeta)) mkdir($carpeta, 0777, true);

        // Siempre guardamos la foto como alumno{id}.jpg
        $nombreArchivo = "alumno" . $idAlumno . ".jpg";
        $rutaDestino = $carpeta . $nombreArchivo;

        if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
            throw new Exception("Error al guardar la foto.");
        }

        // Actualizar BD
        $stmt = $this->db->prepare("UPDATE alumno SET foto_nombre = :foto WHERE id_alumno = :id");
        $stmt->execute([':foto' => $nombreArchivo, ':id' => $idAlumno]);

        return $nombreArchivo;

    } catch (Exception $e) {
        throw new Exception("Error al guardar foto: " . $e->getMessage());
    }
}

public function guardarFotoBase64(string $base64, int $idAlumno): string
{
    // Quitar encabezado data:image/...
    if (strpos($base64, "base64,") !== false) {
        $base64 = explode("base64,", $base64)[1];
    }

    // Decodificar
    $imgData = base64_decode($base64);
    if ($imgData === false) {
        throw new Exception("Error al decodificar imagen base64");
    }

    // Carpeta
    $carpeta = __DIR__ . '/../../public/Imagenes/';
    if (!file_exists($carpeta)) mkdir($carpeta, 0777, true);

    // Nombre final
    $nombreArchivo = "alumno" . $idAlumno . ".jpg";
    $rutaDestino = $carpeta . $nombreArchivo;

    // Guardar archivo final
    file_put_contents($rutaDestino, $imgData);

    // Actualizar BD
    $stmt = $this->db->prepare("UPDATE alumno SET foto_nombre = :foto WHERE id_alumno = :id");
    $stmt->execute([':foto' => $nombreArchivo, ':id' => $idAlumno]);

    return $nombreArchivo;
}


}

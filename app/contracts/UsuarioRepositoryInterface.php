<?php

namespace App\Contracts;

interface UsuarioRepositoryInterface
{
    public function buscarPorNombreUsuario($nombreUsuario);
    public function validarCUI($usuarioID, $cui);
    public function listarTodos();
    public function obtenerPorID($usuarioID);
    public function crear($data);
    public function actualizar($usuarioID, $data);
    public function cambiarPassword($usuarioID, $passwordHash);
    public function filtrar($filtros);
    public function existeNombreUsuario($nombreUsuario);
    public function existeNombreUsuarioExcepto($nombreUsuario, $usuarioID);
    public function existeDNI($dni);
    public function existeDNIExcepto($dni, $usuarioID);
    public function existeCUI($cui);
    public function existeCUIExcepto($cui, $usuarioID);
    public function mapToUsuario($data);
    public function findById($id);
    public function delete($id);
}

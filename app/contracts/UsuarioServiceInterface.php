<?php

namespace App\Contracts;

interface UsuarioServiceInterface
{
    public function login($nombreUsuario, $password);
    public function validarCUI($usuarioID, $cui);
    public function listarTodos();
    public function obtenerPorID($usuarioID);
    public function crear($data);
    public function actualizar($usuarioID, $data);
    public function eliminar($usuarioID);
    public function cambiarPassword($usuarioID, $nuevaPassword);
    public function filtrar($filtros);
    public function inactivarUsuario($usuarioID);
    public function activarUsuario($usuarioID);
    public function estaActivo($usuarioID);
    public function buscarPorNombreUsuario($nombreUsuario);
}

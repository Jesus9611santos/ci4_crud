<?php

// 1. OBLIGATORIO: El cajón donde vive el modelo
namespace App\Models;

// 2. OBLIGATORIO: Importamos el Modelo base moderno de CI4
use CodeIgniter\Model;

class ProductoModel extends Model
{
    // 3. Le decimos qué tabla de la base de datos va a controlar
    protected $table            = 'productos';
    protected $primaryKey       = 'id';
    
    // 4. SEGURIDAD ESTILO LARAVEL: Campos que permites que el usuario llene/modifique.
    // Si no pones esto, CI4 por seguridad ignorará los datos del formulario.
    protected $allowedFields    = ['nombre', 'precio', 'stock']; 

    // Desactivamos los timestamps automáticos (created_at/updated_at) si tu tabla no los tiene
    protected $useTimestamps    = false; 
}
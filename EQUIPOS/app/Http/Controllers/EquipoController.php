<?php
namespace App\Http\Controllers;

class EquipoController extends Controller
{
    public function index()
    {
        return view('equipos.index');
    }
}
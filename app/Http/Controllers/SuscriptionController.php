<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Suscription;

use App\Services\SuscriptionService;
use App\Models\Suscriber;

class SuscriptionController extends Controller
{
    protected $suscription;
    
    public function __construct() {
        $this->suscription = new SuscriptionService();
    }

    public function suscriptions(Suscription $request) {
        
        $correoValido = $this->suscription->validarCorreo($request->email);
        
        Suscriber::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'status' => boolval($correoValido),
        ]);

        return response()->json([
            'msg' => 'registro exitoso'
        ]);
    }
}

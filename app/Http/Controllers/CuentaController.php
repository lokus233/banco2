<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Cuenta;
use App\Models\Movimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CuentaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('cuentas.index', ['cuentas' => Cuenta::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cuentas.create', ['clientes' => Cliente::all()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero' => 'required|string|max:8|unique:cuentas,numero',
            'cliente_id' => 'required|exists:clientes,id',
        ]);

        Cuenta::create($validated);
        return redirect()->route('cuentas.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cuenta $cuenta, Request $request)
{
    $query = $cuenta->movimientos()->orderBy('fecha')->orderBy('created_at');

    if ($request->filled('fecha')) {
        $query->whereDate('fecha', $request->fecha);
    }

    $movimientos = $query->get();

    $saldoParcial = 0;
    foreach ($movimientos as $mov) {
        $saldoParcial += $mov->importe;
        $mov->saldo_parcial = $saldoParcial;
    }

    $saldoActual = $cuenta->movimientos->sum('importe');

    return view('cuentas.show', [
        'cuenta' => $cuenta,
        'movimientos' => $movimientos,
        'saldo' => $saldoActual,
        'fechaFiltro' => $request->fecha,
    ]);
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cuenta $cuenta)
    {
        return view('cuentas.edit', ['cuenta' => $cuenta,
                                     'clientes' => Cliente::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cuenta $cuenta)
    {
        $validated = $request->validate([
            'numero' => 'required|string|max:8|unique:cuentas,numero',
            'cliente_id' => 'required|exists:clientes,id',

        ]);
        $cuenta->update($validated);
        return redirect()->route('cuentas.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cuenta $cuenta)
    {
        $cuenta->delete();
        return redirect()->route('cuentas.index');
    }

    public function agregar_movimiento(Request $request, Cuenta $cuenta){
        Movimiento::create([
            'numero' => $request->numero,
            'fecha' => Carbon::now(),
            'importe' => $request->importe,
            'saldo_parcial' =>$cuenta->movimientos->sum('importe')+ $request->importe,
            'concepto' => $request->concepto,
            'cuenta_id' => $cuenta->id,
        ]);
        return redirect()->route('cuentas.show', $cuenta);
    }
}

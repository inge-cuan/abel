<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $empleados = Empleado::all();
        return view('empleados.index', compact('empleados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('empleados.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:empleados,email',
            'password' => 'required|min:6',
            'salario' => 'required|numeric|min:0',
            'fecha_contratacion' => 'required|date',
            'habilidades' => 'nullable|array',
            'activo' => 'boolean',
            'biografia' => 'nullable|string'
        ]);

        Empleado::create($request->all());

        return redirect()->route('empleados.index')
            ->with('success', 'Empleado creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Empleado $empleado)
    {
        return view('empleados.show', compact('empleado'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empleado $empleado)
    {
        return view('empleados.edit', compact('empleado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Empleado $empleado)
    {
        $rules = [
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:empleados,email,' . $empleado->id,
            'salario' => 'required|numeric|min:0',
            'fecha_contratacion' => 'required|date',
            'habilidades' => 'nullable|array',
            'activo' => 'boolean',
            'biografia' => 'nullable|string'
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'min:6';
        }

        $validated = $request->validate($rules);

        if (!$request->filled('password')) {
            unset($validated['password']);
        }

        $empleado->update($validated);

        return redirect()->route('empleados.index')
            ->with('success', 'Empleado actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empleado $empleado)
    {
        $empleado->delete();

        return redirect()->route('empleados.index')
            ->with('success', 'Empleado eliminado exitosamente.');
    }

    public function aumentarSalario(Request $request, Empleado $empleado)
    {
        $request->validate([
            'porcentaje' => 'required|numeric|min:0|max:100'
        ]);

        $empleado->aumentarSalario($request->porcentaje);

        return redirect()->route('empleados.show', $empleado)
            ->with('success', "Salario aumentado en {$request->porcentaje}%");
    }
}

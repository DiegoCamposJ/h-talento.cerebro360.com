<?php

namespace App\Http\Controllers;

use App\Departamento;
use Illuminate\Http\Request;
use App\Imports\DepartamentosImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;


class DepartamentoController extends Controller
{

    public function index()
    {
        //
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        if (auth()->user()->can('crear-cargo')) {
            $dt = Carbon::now();


            $validatedData = $request->validate([
                'nombre' => 'required|max:200',
                'padre_id' => 'required|numeric|min:0',
                'slEmpre' => 'required|max:200'
            ]);


            $empresa = DB::table('empresas')
                ->where('slug', $request->input('slEmpre'))
                ->select('id', 'ruc', 'nombre', 'ciudad', 'representante', 'telefono', 'slug')
                ->first();



            $Departamento = Departamento::create([
                'slug' => 'dp' . Str::random(5) . $dt->timestamp,
                'empresa_id' => $empresa->id,
                'nombre' => strtoupper($request->input('nombre')),
                'estado' => 'ACTIVO',
                'fecha_registro' => Carbon::now(),
                'usuario_registro' => Auth::user()->id,
                'codigo' => '0',
                'departamento_padre' => $request->input('padre_id'),
            ]);

            Session::flash('message', 'Departamento registrado correctamente');
            return redirect()->action([DepartamentoController::class, 'listarDepartamentos'], ['slug' => $empresa->slug]);

        }
        return redirect('/home');
    }


    public function show(Departamento $departamento)
    {
        //
    }


    public function edit(Departamento $departamento)
    {
        //
    }


    public function update(Request $request, Departamento $departamento)
    {
        //
    }


    public function EliminarDepartamento($id)
    {
        if (auth()->user()->can('crear-campana')) {
            try {
                // Buscar el departamento y su empresa
                $departamento = DB::table('departamentos')
                    ->where('id', $id)
                    ->first();

                if (!$departamento) {
                    Session::flash('error', 'Departamento no encontrado');
                    return redirect()->back();
                }

                // Buscar la empresa
                $empresa = DB::table('empresas')
                    ->where('id', $departamento->empresa_id)
                    ->first();

                // Actualizar el estado a INACTIVO (en minúsculas para coincidir con la base de datos)
                DB::table('departamentos')
                    ->where('id', $id)
                    ->update(['estado' => 'INACTIVO']);

                Session::flash('message', 'Departamento eliminado correctamente');
                return redirect()->action([DepartamentoController::class, 'listarDepartamentos'], ['slug' => $empresa->slug]);
            } catch (\Exception $e) {
                Session::flash('error', 'Error al eliminar el departamento: ' . $e->getMessage());
                return redirect()->back();
            }
        }

        return redirect('/home');
    }


    public function listarDepartamentos($slugEmpresa)
    {

        $empresa = DB::table('empresas')
            ->where('slug', '=', $slugEmpresa)
            ->select('id', 'ruc', 'nombre', 'ciudad', 'representante', 'telefono', 'slug')
            ->first();


        $departamentos = DB::table('departamentos')
            ->where('empresa_id', $empresa->id)
            ->where('estado', 'ACTIVO')
            ->select('id', 'slug', 'nombre', 'empresa_id', 'estado')
            ->orderBy('nombre')
            ->paginate(30);



        return view('departamentos.listar', ['departamentos' => $departamentos, 'slugEmpresa' => $slugEmpresa]);
    }


    public function crearDepartamento($slugEmpresa)
    {
        if (auth()->user()->can('crear-campana')) {
            $empresa = DB::table('empresas')
                ->where('slug', $slugEmpresa)
                ->select('id', 'ruc', 'nombre', 'ciudad', 'representante', 'telefono', 'slug')
                ->first();


            $padre = DB::table('departamentos')
                ->select('nombre', 'id')
                ->where('estado', 'ACTIVO')
                ->where('empresa_id', $empresa->id)
                ->orderBy('nombre')
                ->pluck('nombre', 'id');

            $padre->prepend('---SIN DEPARTAMENTO PADRE---', 0);

            return view('departamentos.crear', [
                'slugEmpresa' => $slugEmpresa,
                'padre' => $padre,
                'rol' => Auth::user()->rol
            ]);
        }
        return redirect('/home');
    }


    public function excelVista()
    {
        return view('BGR.h1.departamentos.cargar_departamentos');
    }

    //CARGA DESDE EXCEL
    public function excelUpBGR(Request $request)
    {
        $file = $request->file('file');
        Excel::import(new DepartamentosImport, $file);
        notify()->success('Departamentos cargados correctamente');
        return redirect('listarDepartamentos');
    }
}

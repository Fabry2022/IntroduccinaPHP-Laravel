@extends('layouts.app')

@section('content')
    <div class="w-full max-w-lg mx-auto">
        <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
            <h2 class="block text-gray-700 text-xl font-bold mb-6 border-b pb-2">Editar Proyecto</h2>

            <form action="{{ route('proyectos.update', $proyecto->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="NombreProyecto">
                        Nombre del Proyecto
                    </label>
                    <input
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        id="NombreProyecto" type="text" name="NombreProyecto" value="{{ $proyecto->NombreProyecto }}"
                        required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="fuenteFondos">
                        Fuente de Fondos
                    </label>
                    <input
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        id="fuenteFondos" type="text" name="fuenteFondos" value="{{ $proyecto->fuenteFondos }}" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="MontoPlanificado">
                        Monto Planificado ($)
                    </label>
                    <input
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        id="MontoPlanificado" type="number" step="0.01" name="MontoPlanificado"
                        value="{{ $proyecto->MontoPlanificado }}" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="MontoPatrocinado">
                        Monto Patrocinado ($)
                    </label>
                    <input
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        id="MontoPatrocinado" type="number" step="0.01" name="MontoPatrocinado"
                        value="{{ $proyecto->MontoPatrocinado }}" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="MontoFondosPropios">
                        Monto Fondos Propios ($)
                    </label>
                    <input
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        id="MontoFondosPropios" type="number" step="0.01" name="MontoFondosPropios"
                        value="{{ $proyecto->MontoFondosPropios }}" required>
                </div>

                <div class="flex items-center justify-between">
                    <button
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                        type="submit">
                        Actualizar Proyecto
                    </button>
                    <a class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800"
                        href="{{ route('proyectos.index') }}">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
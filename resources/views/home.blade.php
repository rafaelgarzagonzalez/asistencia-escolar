@extends('layout')

@section('content')
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Sistema de Asistencia Escolar</h1>
        <p class="text-gray-600">Gestiona estudiantes, cursos y registra asistencias de forma sencilla</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Estudiantes -->
        <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow">
            <div class="text-blue-500 mb-4">
                <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Estudiantes</h2>
            <p class="text-gray-600 mb-4 text-center">Administra la información de los estudiantes</p>
            <div class="space-y-2">
                <a href="{{ route('students.index') }}" class="block w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">
                    Ver Estudiantes
                </a>
                <a href="{{ route('students.create') }}" class="block w-full bg-blue-100 hover:bg-blue-200 text-blue-700 font-bold py-2 px-4 rounded text-center">
                    Nuevo Estudiante
                </a>
            </div>
        </div>

        <!-- Grados -->
        <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow">
            <div class="text-green-500 mb-4">
                <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Grados</h2>
            <p class="text-gray-600 mb-4 text-center">Gestiona los grados disponibles</p>
            <div class="space-y-2">
                <a href="{{ route('courses.index') }}" class="block w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-center">
                    Ver Grados
                </a>
                <a href="{{ route('courses.create') }}" class="block w-full bg-green-100 hover:bg-green-200 text-green-700 font-bold py-2 px-4 rounded text-center">
                    Nuevo Grado
                </a>
            </div>
        </div>

        <!-- Asistencias -->
        <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow">
            <div class="text-purple-500 mb-4">
                <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Asistencias</h2>
            <p class="text-gray-600 mb-4 text-center">Registra y consulta asistencias</p>
            <div class="space-y-2">
                <a href="{{ route('attendances.index') }}" class="block w-full bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded text-center">
                    Ver Asistencias
                </a>
                <a href="{{ route('attendances.create') }}" class="block w-full bg-purple-100 hover:bg-purple-200 text-purple-700 font-bold py-2 px-4 rounded text-center">
                    Registrar Asistencia
                </a>
            </div>
        </div>
    </div>

    <!-- Estadísticas rápidas -->
    <div class="mt-12 bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Resumen</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="text-center p-4 bg-blue-50 rounded">
                <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Student::count() }}</p>
                <p class="text-gray-600">Estudiantes</p>
            </div>
            <div class="text-center p-4 bg-green-50 rounded">
                <p class="text-3xl font-bold text-green-600">{{ \App\Models\Course::count() }}</p>
                <p class="text-gray-600">Grados</p>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded">
                <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Attendance::count() }}</p>
                <p class="text-gray-600">Asistencias Registradas</p>
            </div>
        </div>
    </div>
@endsection

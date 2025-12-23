<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asistencia Escolar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow mb-8">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="/" class="text-xl font-bold text-blue-600">Asistencia Escolar</a>
                <div class="space-x-4">
                    <a href="{{ route('students.index') }}" class="text-gray-600 hover:text-blue-600">Estudiantes</a>
                    <a href="{{ route('courses.index') }}" class="text-gray-600 hover:text-blue-600">Grados</a>
                    <a href="{{ route('attendances.index') }}" class="text-gray-600 hover:text-blue-600">Asistencias</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>

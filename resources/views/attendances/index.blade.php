@extends('layout')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Asistencias</h1>
        <a href="{{ route('attendances.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Registrar Asistencia
        </a>
    </div>

    <div class="bg-white shadow-md rounded my-6">
        <table class="min-w-full table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">Fecha</th>
                    <th class="py-3 px-6 text-left">Estudiante</th>
                    <th class="py-3 px-6 text-left">Grado</th>
                    <th class="py-3 px-6 text-center">Estado</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @foreach($attendances as $attendance)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-left whitespace-nowrap">{{ $attendance->date->format('d/m/Y') }}</td>
                        <td class="py-3 px-6 text-left">{{ $attendance->student->name }}</td>
                        <td class="py-3 px-6 text-left">{{ $attendance->course->name }}</td>
                        <td class="py-3 px-6 text-center">
                            <span class="py-1 px-3 rounded-full text-xs
                                @if($attendance->status == 'present') bg-green-200 text-green-600
                                @elseif($attendance->status == 'absent') bg-red-200 text-red-600
                                @else bg-yellow-200 text-yellow-600 @endif">
                                {{ ucfirst($attendance->status) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

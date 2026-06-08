@extends('layouts.admin')

@section('title', 'Logs del Sistema')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 class="main__title" style="margin-bottom: 0;">Registro de Errores (Logs)</h1>
        <a href="{{ route('juegos.inicio') }}" class="btn-action-sm">← Volver al Panel</a>
    </div>

    <div class="card" style="background-color: #0f172a; border-color: #1e293b;">
        <span class="card__label" style="color: #38bdf8; font-weight: 700; margin-bottom: 1rem; display: block;">
            Últimas 100 líneas del servidor (Lo más reciente primero)
        </span>
        
        <pre style="
            background-color: #1e293b; 
            color: #e2e8f0; 
            padding: 1.5rem; 
            border-radius: 8px; 
            overflow-x: auto; 
            font-family: 'Courier New', Courier, monospace; 
            font-size: 0.85rem; 
            line-height: 1.5;
            white-space: pre-wrap;
            max-height: 60vh;
            overflow-y: auto;
        ">{{ $contenidoLogs }}</pre>
    </div>
@endsection
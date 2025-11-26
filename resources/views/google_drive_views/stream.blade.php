@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Stream de un Archivo Grande desde Google Drive</h2>
    <form action="{{ url('/google-drive/stream') }}" method="GET">
        @csrf
        <div class="form-group">
            <label for="path">Ruta del archivo:</label>
            <input type="text" name="path" id="path" class="form-control" placeholder="your-folder/filename" required>
        </div>
        <button type="submit" class="btn btn-info mt-2">Iniciar Stream</button>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Descargar un Archivo de Google Drive</h2>
    <form action="{{ url('/google-drive/download') }}" method="GET">
        @csrf
        <div class="form-group">
            <label for="path">Ruta del archivo:</label>
            <input type="text" name="path" id="path" class="form-control" placeholder="your-folder/filename.jpg" required>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Descargar</button>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Crear un Directorio en Google Drive</h2>
    <form action="{{ url('/google-drive/directory') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="path">Nombre del directorio:</label>
            <input type="text" name="path" id="path" class="form-control" placeholder="your-folder" required>
        </div>
        <button type="submit" class="btn btn-success mt-2">Crear</button>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Eliminar un Archivo de Google Drive</h2>
    <form action="{{ url('/google-drive/file') }}" method="POST">
        @csrf
        @method('DELETE')
        <div class="form-group">
            <label for="path">Ruta del archivo:</label>
            <input type="text" name="path" id="path" class="form-control" placeholder="your-folder/filename.jpg" required>
        </div>
        <button type="submit" class="btn btn-danger mt-2">Eliminar</button>
    </form>
</div>
@endsection

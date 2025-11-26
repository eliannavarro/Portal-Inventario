@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Subir un Archivo a Google Drive</h2>
    <form action="{{ url('/google-drive/upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="file">Selecciona un archivo:</label>
            <input type="file" name="file" id="file" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Subir</button>
    </form>
</div>
@endsection

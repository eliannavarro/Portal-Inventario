@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Listar Archivos y Carpetas de Google Drive</h2>
    <form action="{{ url('/google-drive/list') }}" method="GET">
        @csrf
        <div class="form-group">
            <label for="path">Ruta del directorio:</label>
            <input type="text" name="path" id="path" class="form-control" placeholder="your-folder" value="/" required>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Listar</button>
    </form>

    @if(isset($items))
    <div class="mt-4">
        <h4>Contenido:</h4>
        <ul>
            @foreach($items as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>
    @endif
</div>
@endsection

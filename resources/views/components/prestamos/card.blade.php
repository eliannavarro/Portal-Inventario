{{-- COMPONENTE PARA CADA TARJETA --}}
<div class="card">
    <div class="card-image" style="padding: 0.5em;">
        <img class="logo" src="{{ $logo }}" alt="LOGO" style="height: 50%;">
    </div>
    <div class="card-content">
        <div class="card-header">
            <h4>{{ $title }}</h4>
        </div>
        
        <div class="card-body">
            <p class="description short">{{ Str::limit($description, 100, '...') }} <span class="more-text">ver más</span></p>
            <p class="description full" style="display: none;">{{ $description }}</p>
        </div>
        
        <div class="card-buttons">
            <div class="card-links">
                <form action="{{ route('prestamo.download') }}" method="POST">
                    @csrf
                    <input type="hidden" name="format" value="{{ $index }}">
                    <button type="submit" class="custom-link">DESCARGAR FORMATO</button>
                </form>
            </div>
            
            <div class="card-links">
                <a class="custom-link" href="{{ $formLink }}">DIGILENCIAR VIRTUALMENTE</a>
            </div>
        </div>
    </div>
</div>

{{-- <script>
    function toggleDescription(card) {
        const shortDescription = card.querySelector('.description.short');
        const fullDescription = card.querySelector('.description.full');
        const moreText = shortDescription.querySelector('.more-text');

        if (fullDescription.style.display === 'none' || fullDescription.style.display === '') {
            fullDescription.style.display = 'block';
            shortDescription.style.display = 'none';
            // moreText.innerText = 'ver menos';
        } else {
            fullDescription.style.display = 'none';
            shortDescription.style.display = 'inline';
            moreText.innerText = 'ver más';
        }
    }
</script> --}}
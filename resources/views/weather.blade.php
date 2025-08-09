<header class="d-flex masthead" style="background: url('{{ asset('images/sunny_sky_with_white_clouds.jpg') }}?h=1148dc5bc827f12504ca8de0feb19d9a');">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bss-overrides.css') }}">
    <link rel="stylesheet" href="{{ asset('css/source_sans_pro.css') }}">
    <script src="{{ asset('js/stylish-portfolio.js') }}"></script>

    <div class="container mt-6 pt-0 pb-5 my-auto text-center">
        {{-- Здесь условие для заголовка --}}
        <h1 class="mb-1">
            @if(!empty($city))
                Погода в {{ $city }}
            @else
                Погода
            @endif
        </h1>

        <!-- Форма ввода города -->
        <form action="{{ route('sinoptik.show') }}" method="GET" class="mb-4">
            <div class="input-group justify-content-center">
                <input type="text" id="city" name="city" class="form-control w-50" placeholder="Введите город" required value="{{ $city ?? '' }}">
                <button type="submit" class="btn btn-primary">Показать погоду</button>
                <button type="button" class="btn btn-success ms-2" onclick="window.open('{{ $weatherUrl ?? '#' }}', '_blank')">Детальніше</button>
            </div>
        </form>

        <!-- Данные о погоде -->
        @if(isset($temp) && isset($weather))
            <h3>Температура: {{ $temp }}°C</h3>
            <p>Описание: {{ $weather }}</p>
        @else
            <p>Введите город и нажмите "Показать погоду"</p>
        @endif

    </div>
</header>

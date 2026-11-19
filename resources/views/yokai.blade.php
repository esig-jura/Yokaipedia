@extends('base')

@section('content')

    <div class="yokaipedia-game">

        <header class="game-header">
            <div class="game-logo">
                <span class="logo-flower">✿</span>
                <div>
                    <strong>YŌKAIPEDIA</strong>
                    <small>ARCHIVES OCCULTES • 世界の妖怪</small>
                </div>
            </div>

            <div class="register-number">
                {{ str_pad($yokais->count(), 3, '0', STR_PAD_LEFT) }} CRÉATURES RECENSÉES
            </div>
        </header>

        @if($yokais->count())

            <div class="yokai-grid">

                @foreach($yokais as $yokai)

                    <a class="yokai-card" href="{{ route('yokais.show', ['id' => $yokai->id]) }}">

                        <div class="yokai-card-image">
                            @if($yokai->image_url)
                                <img src="{{ asset($yokai->image_url) }}"
                                     alt="{{ $yokai->nom }}"
                                     loading="lazy">
                            @else
                                <div class="missing-creature"><span>妖</span></div>
                            @endif
                        </div>

                        <div class="yokai-card-body">
                            <h2>{{ $yokai->nom }}</h2>

                            @if($yokai->pays || $yokai->danger)
                                <div class="yokai-card-meta">
                                    @if($yokai->pays)
                                        <span><span class="country-symbol">●</span> {{ $yokai->pays->nom }}</span>
                                    @endif

                                    @if($yokai->danger)
                                        <span class="card-danger">
                                            @for($i = 1; $i <= 3; $i++)
                                                <span class="{{ $i <= (int) $yokai->danger->niveau ? 'star-active' : 'star-inactive' }}">★</span>
                                            @endfor
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>

                    </a>

                @endforeach

            </div>

        @else

            <div class="empty-archives">
                <h2>Les archives sont silencieuses...</h2>
                <p>Aucune créature n'a encore été recensée.</p>
            </div>

        @endif

    </div>

@endsection

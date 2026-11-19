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
                <a href="{{ route('yokais.index') }}">← BESTIAIRE</a>
            </div>
        </header>

        <div class="dossier-container">

            <article class="yokai-dossier active-dossier">

                <section class="dossier-left">

                    <div class="creature-display">
                        @if($yokai->image_url)
                            <img src="{{ asset($yokai->image_url) }}"
                                 class="yokai-portrait"
                                 alt="{{ $yokai->nom }}">

                            <button class="zoom-trigger" type="button"
                                    data-image="{{ asset($yokai->image_url) }}"
                                    data-name="{{ $yokai->nom }}">
                                <span>⌕</span> EXAMINER
                            </button>
                        @else
                            <div class="missing-creature">
                                <span>妖</span>
                                <small>ILLUSTRATION INDISPONIBLE</small>
                            </div>
                        @endif
                    </div>

                    <div class="creature-identity">
                        <div class="creature-id">N°{{ str_pad($yokai->id, 3, '0', STR_PAD_LEFT) }}</div>

                        <h1>{{ $yokai->nom }}</h1>

                        <div class="identity-separator"></div>

                        <div class="creature-country">
                            <span class="country-symbol">●</span>
                            <span>Origine : {{ $yokai->pays->nom ?? 'Inconnue' }}</span>
                        </div>

                        <div class="creature-danger">
                            <span>Danger :</span>
                            @for($i = 1; $i <= 3; $i++)
                                <span class="{{ $i <= (int) ($yokai->danger->niveau ?? 0) ? 'star-active' : 'star-inactive' }}">★</span>
                            @endfor
                        </div>
                    </div>

                </section>

                <section class="dossier-right">

                    <nav class="dossier-tabs">
                        <button class="dossier-tab selected" type="button" data-tab="description"><span>✿</span> Description</button>
                        <button class="dossier-tab" type="button" data-tab="indices"><span>⌕</span> Indices</button>
                        <button class="dossier-tab" type="button" data-tab="observations"><span>▤</span> Observations</button>
                    </nav>

                    <div class="report-window">

                        <div class="tab-content active-content" data-content="description">
                            <div class="report-text">{{ $yokai->description ?: 'Aucune description disponible dans les archives.' }}</div>
                        </div>

                        <div class="tab-content" data-content="indices">
                            <div class="report-heading">Indices recueillis</div>
                            <p class="report-text">{{ $yokai->faiblesse ?: 'Aucun indice supplémentaire n’a encore été découvert.' }}</p>
                        </div>

                        <div class="tab-content" data-content="observations">
                            <div class="report-heading">Observations de l'archiviste</div>

                            <div class="observation-line">
                                <span>IDENTIFIANT</span>
                                <strong>{{ str_pad($yokai->id, 3, '0', STR_PAD_LEFT) }}</strong>
                            </div>
                            <div class="observation-line">
                                <span>ORIGINE RECENSÉE</span>
                                <strong>{{ $yokai->pays->nom ?? 'Inconnue' }}</strong>
                            </div>
                            <div class="observation-line">
                                <span>CLASSE DE DANGER</span>
                                <strong>{{ $yokai->danger->niveau ?? 'Non évaluée' }} / 3</strong>
                            </div>
                        </div>

                        <div class="report-arrow">▼</div>
                    </div>

                    <section class="weakness-panel">
                        <div class="weakness-header">
                            <span class="weakness-magnifier">⌕</span>
                            <h2>Faiblesse — Indice découvert</h2>
                        </div>
                        <div class="weakness-body">
                            <div class="weakness-illustration">
                                <span>妖</span>
                                <small>INDICE</small>
                            </div>
                            <div class="weakness-description">
                                {{ $yokai->faiblesse ?: 'Aucune faiblesse connue à ce jour.' }}
                            </div>
                        </div>
                    </section>

                </section>

            </article>

        </div>

        {{-- LOUPE --}}
        <div class="zoom-overlay" id="zoomOverlay">
            <div class="zoom-window">
                <div class="zoom-header">
                    <div>
                        <small>LABORATOIRE D'OBSERVATION</small>
                        <h2 id="zoomTitle">Examen de la créature</h2>
                    </div>
                    <button type="button" id="closeZoom">×</button>
                </div>
                <div class="zoom-image-container">
                    <img id="zoomImage" src="" alt="">
                </div>
                <div class="zoom-footer">
                    MOLETTE : ZOOMER
                    <span>ECHAP : FERMER</span>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Onglets
            document.querySelectorAll('.dossier-tab').forEach(tab => {
                tab.addEventListener('click', function () {
                    const target = this.dataset.tab;

                    document.querySelectorAll('.dossier-tab').forEach(b =>
                        b.classList.toggle('selected', b === this));

                    document.querySelectorAll('.tab-content').forEach(c =>
                        c.classList.toggle('active-content', c.dataset.content === target));
                });
            });

            // Loupe
            const overlay = document.getElementById('zoomOverlay');
            const zoomImage = document.getElementById('zoomImage');
            const zoomTitle = document.getElementById('zoomTitle');
            let scale = 1;

            document.querySelectorAll('.zoom-trigger').forEach(button => {
                button.addEventListener('click', function () {
                    zoomImage.src = this.dataset.image;
                    zoomImage.alt = this.dataset.name;
                    zoomTitle.textContent = 'Examen : ' + this.dataset.name;
                    scale = 1;
                    zoomImage.style.transform = 'scale(1)';
                    overlay.classList.add('visible');
                });
            });

            function closeZoom() {
                overlay.classList.remove('visible');
                zoomImage.src = '';
                scale = 1;
            }

            document.getElementById('closeZoom').addEventListener('click', closeZoom);
            overlay.addEventListener('click', e => { if (e.target === overlay) closeZoom(); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape') closeZoom(); });

            zoomImage.addEventListener('wheel', e => {
                e.preventDefault();
                scale += e.deltaY < 0 ? 0.15 : -0.15;
                scale = Math.max(1, Math.min(3, scale));
                zoomImage.style.transform = `scale(${scale})`;
            }, { passive: false });

        });
    </script>

@endsection

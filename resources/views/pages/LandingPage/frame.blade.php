<section id="referensi">
    <div class="frame-container">
        <div class="title wow animate__fadeInUp">
            <h3>Referensi Buat <span class="highlight">Loe</span></h3>
        </div>
        @php
            $akun = [
                ['link' => 'jasoncabral20/architecture/'],
                ['link' => 'buildgreenprefabs/forest-houses/'],
                ['link' => 'lalixpedia/modern-house/'],
                ['link' => 'jhiuyi568/home-ideas/']
            ];

            $index = date('z') % count($akun);
            $selectedLink = $akun[$index];
        @endphp
        <a data-pin-do="embedBoard" data-pin-board-width="1980" data-pin-scale-height="600" data-pin-scale-width="80"
        href="https://www.pinterest.com/{{ $selectedLink['link'] }}">
        </a>
    </div>
</section>

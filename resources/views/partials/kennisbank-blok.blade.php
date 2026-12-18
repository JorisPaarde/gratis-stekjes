{{-- Eén inhoudsblok van een kennisbankartikel (data/kennisbank/*.json → «inhoud»). --}}
@php
  $type = $block['type'] ?? '';
  $maandNamen = ['jan', 'feb', 'mrt', 'apr', 'mei', 'jun', 'jul', 'aug', 'sep', 'okt', 'nov', 'dec'];
  $huidigeMaand = (int) now()->timezone('Europe/Amsterdam')->format('n');
@endphp
@switch($type)
  @case('h2')
    <h2 id="{{ \Illuminate\Support\Str::slug($block['tekst'] ?? '') }}">{{ $block['tekst'] ?? '' }}</h2>
    @break

  @case('h3')
    <h3 id="{{ \Illuminate\Support\Str::slug($block['tekst'] ?? '') }}">{{ $block['tekst'] ?? '' }}</h3>
    @break

  @case('p')
    {{-- [[slug|tekst]] wordt een link naar dat artikel; [[@stektips|tekst]] naar het overzicht per plant. --}}
    @if(!empty($block['foto']))
      <figure class="kb-sectie-foto">
        <x-artikel-picture :id="$block['foto']" sizes="(max-width: 760px) 100vw, 42rem" />
      </figure>
    @endif
    @php
      $linkRoutes = [
          '@stektips' => 'stektips.index',
          '@aanbod' => 'aanbod',
          '@vermeerderen' => 'vermeerderen',
          // Query-type is zaadbibliotheek (interne sleutel); ankertekst mag «zadenbibliotheek» zijn.
          '@zadenbibliotheken' => ['deelplekken', ['type' => 'zaadbibliotheek']],
      ];
      $html = preg_replace_callback('/\[\[(@?(?:soort\/)?[a-z0-9-]+)\|([^\]]+)\]\]/', function ($m) use ($linkRoutes) {
          if (str_starts_with($m[1], '@soort/')) {
              $slug = substr($m[1], strlen('@soort/'));
              $url = preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug) === 1
                  ? route('stektips.show', ['slug' => $slug])
                  : null;
          } elseif (str_starts_with($m[1], '@')) {
              if (! isset($linkRoutes[$m[1]])) {
                  $url = null;
              } else {
                  $target = $linkRoutes[$m[1]];
                  $url = is_array($target)
                      ? route($target[0], $target[1] ?? [])
                      : route($target);
              }
          } else {
              $url = route('stektips.artikel', ['slug' => $m[1]]);
          }

          return $url === null ? $m[2] : '<a href="'.e($url).'">'.$m[2].'</a>';
      }, e($block['tekst'] ?? ''));
    @endphp
    <p>{!! $html !!}</p>
    @break

  @case('ol')
  @case('ul')
    @if(!empty($block['items']))
      <{{ $type }}>
        @foreach($block['items'] as $item)
          <li>{{ $item }}</li>
        @endforeach
      </{{ $type }}>
    @endif
    @break

  @case('tip')
    <aside @if(!empty($block['anker'])) id="{{ $block['anker'] }}" @endif class="kb-tip" role="note">
      <span class="kb-tip-icoon" aria-hidden="true">💡</span>
      <div>
        @if(!empty($block['titel']))<p class="kb-tip-titel">{{ $block['titel'] }}</p>@endif
        @if(!empty($block['tekst']))<p>{{ $block['tekst'] }}</p>@endif
        @if(!empty($block['items']) && is_array($block['items']))
          <ul class="kb-tip-lijst">
            @foreach($block['items'] as $tipItem)
              <li>{{ $tipItem }}</li>
            @endforeach
          </ul>
        @endif
      </div>
    </aside>
    @break

  @case('feiten')
    {{-- Korte feitenregel (Wanneer / Dikte / Past bij): label + waarde, goed scanbaar op mobiel. --}}
    @if(!empty($block['items']) && is_array($block['items']))
      <dl class="kb-feiten">
        @foreach($block['items'] as $feit)
          @if(is_array($feit) && !empty($feit['label']) && !empty($feit['tekst']))
            <div class="kb-feit">
              <dt>{{ $feit['label'] }}</dt>
              <dd>{{ $feit['tekst'] }}</dd>
            </div>
          @endif
        @endforeach
      </dl>
    @endif
    @break

  @case('uitklap')
    {{-- Uitklapbaar kader met korte lijst (veelgemaakte fouten, nazorg). «open» => standaard open. --}}
    @if(!empty($block['items']) && is_array($block['items']))
      <details @if(!empty($block['anker'])) id="{{ $block['anker'] }}" @endif @class(['kb-uitklap', 'kb-uitklap--'.($block['variant'] ?? 'neutraal')]) @if(!empty($block['dicht_mobiel'])) data-open-mobiel="0" @endif @if(!empty($block['open'])) open @endif>
        <summary>{{ $block['titel'] ?? 'Meer' }}</summary>
        <ul>
          @foreach($block['items'] as $uitItem)
            <li>{{ $uitItem }}</li>
          @endforeach
        </ul>
      </details>
    @endif
    @break

  @case('nu')
    {{-- Wat kun je deze maand vermeerderen? Uit data/nu-te-stekken.json (Europe/Amsterdam). --}}
    @php
      $nu = app(\App\Services\NuTeStekken::class)->blockForViews();
      $nuLabels = ['stek' => 'Stekken', 'scheut' => 'Stekken', 'deling' => 'Scheuren', 'zaad' => 'Zaaien', 'enten' => 'Enten', 'afleggen' => 'Afleggen'];
      $nuPijler = ['stek' => 'stekken', 'scheut' => 'stekken', 'deling' => 'scheuren', 'zaad' => 'zaaien', 'enten' => 'fruitbomen-enten', 'afleggen' => 'afleggen'];
    @endphp
    @if($nu)
      <p class="kb-nu-intro">In {{ $nu['maand_naam'] }} kun je dit doen:</p>
      <ul class="kb-nu">
        @foreach($nu['groepen'] as $groep)
          <li class="kb-nu-groep">
            <p class="kb-nu-kop">
              @php $m = (string) ($groep['methode'] ?? ''); @endphp
              @if(isset($nuPijler[$m]))
                <a class="badge" href="{{ route('stektips.artikel', ['slug' => $nuPijler[$m]]) }}">{{ $nuLabels[$m] }}</a>
              @endif
              <strong>{{ $groep['titel'] ?? '' }}</strong>
            </p>
            <p>{{ $groep['tip'] ?? '' }}</p>
            @if(!empty($groep['planten']))
              <p class="kb-nu-planten">
                @foreach(array_slice($groep['planten'], 0, 8) as $plant)
                  @php $sep = $loop->last ? '' : ', '; @endphp
                  @if(!empty($plant['stek_url']))
                    <a href="{{ $plant['stek_url'] }}">{{ $plant['naam'] }}</a>{{ $sep }}
                  @else
                    {{ $plant['naam'] }}{{ $sep }}
                  @endif
                @endforeach
                @if(count($groep['planten']) > 8)<span class="muted"> en meer</span>@endif
              </p>
            @endif
          </li>
        @endforeach
      </ul>
    @endif
    @break

  @case('kaarten')
    <ul class="kb-kaarten">
      @foreach($block['items'] ?? [] as $kaart)
        <li @class(['kb-kaart', 'kb-kaart--met-foto' => !empty($kaart['foto'])])>
          @if(!empty($kaart['foto']))
            <x-artikel-picture :id="$kaart['foto']" class="kb-kaart-foto" sizes="(max-width: 600px) 100vw, 18rem" />
          @elseif(!empty($kaart['illustratie']))
            @include('partials.illustraties.stek', ['naam' => $kaart['illustratie']])
          @endif
          <h3>{{ $kaart['titel'] ?? '' }}</h3>
          @if(!empty($kaart['wanneer']))<p class="kb-kaart-wanneer">{{ $kaart['wanneer'] }}</p>@endif
          <p>{{ $kaart['tekst'] ?? '' }}</p>
          @if(!empty($kaart['slug']))
            <a class="kb-kaart-link" href="{{ route('stektips.artikel', ['slug' => $kaart['slug']]) }}">Zo doe je het <span aria-hidden="true">→</span></a>
          @endif
        </li>
      @endforeach
    </ul>
    @break

  @case('stappen')
    @if(!empty($block['foto']))
      <figure class="kb-sectie-foto">
        <x-artikel-picture :id="$block['foto']" sizes="(max-width: 760px) 100vw, 42rem" />
      </figure>
    @endif
    @if(!empty($block['illustratie']))
      <div class="kb-stappen-illu">@include('partials.illustraties.stek', ['naam' => $block['illustratie']])</div>
    @endif
    @php $stappenInklap = !empty($block['inklap']); @endphp
    @if($stappenInklap)
      <details class="kb-stappen-inklap" data-open-mobiel="{{ !empty($block['open_mobiel']) ? '1' : '0' }}" open>
        <summary>{{ $block['inklap_titel'] ?? 'Stappen met tekeningen' }} <span class="kb-stappen-aantal">({{ count($block['items'] ?? []) }})</span></summary>
    @endif
    <ol @class(['kb-stappen', 'kb-stappen--met-tekening' => collect($block['items'] ?? [])->contains(fn ($s) => is_array($s) && (!empty($s['svg']) || !empty($s['src'])))])>
      @foreach($block['items'] ?? [] as $stap)
        @php
          $stapSvg = is_array($stap) ? (string) ($stap['svg'] ?? $stap['src'] ?? '') : '';
          $stapSvgOk = $stapSvg !== '' && str_starts_with($stapSvg, '/assets/') && ! str_contains($stapSvg, '..');
          $stapAlt = is_array($stap) ? (string) ($stap['alt'] ?? $stap['titel'] ?? '') : '';
        @endphp
        <li @class(['kb-stap', 'kb-stap--met-tekening' => $stapSvgOk])>
          <div class="kb-stap-tekst">
            <p class="kb-stap-titel">{{ is_array($stap) ? ($stap['titel'] ?? '') : '' }}</p>
            <p>{{ is_array($stap) ? ($stap['tekst'] ?? '') : '' }}</p>
          </div>
          @if($stapSvgOk)
            <figure class="kb-stap-tekening">
              <img
                src="{{ $stapSvg }}"
                alt="{{ $stapAlt }}"
                width="360"
                height="240"
                loading="lazy"
                decoding="async"
              >
            </figure>
          @endif
        </li>
      @endforeach
    </ol>
    @if($stappenInklap)
      </details>
    @endif
    @break

  @case('vergelijk')
    <div class="kb-vergelijk">
      @foreach($block['kolommen'] ?? [] as $kolom)
        <div @class(['kb-vergelijk-kolom', 'kb-vergelijk-kolom--met-foto' => !empty($kolom['foto'])])>
          @if(!empty($kolom['foto']))
            <x-artikel-picture :id="$kolom['foto']" class="kb-vergelijk-foto" sizes="(max-width: 640px) 100vw, 28rem" />
          @elseif(!empty($kolom['illustratie']))
            @include('partials.illustraties.stek', ['naam' => $kolom['illustratie']])
          @endif
          <h3>{{ $kolom['titel'] ?? '' }}</h3>
          <ul>
            @foreach($kolom['items'] ?? [] as $item)
              <li>{{ $item }}</li>
            @endforeach
          </ul>
        </div>
      @endforeach
    </div>
    @break

  @case('kalender')
    <figure class="kb-kalender">
      <div class="kb-kalender-grid" role="table" aria-label="{{ $block['titel'] ?? 'Kalender' }}">
        <div class="kb-kalender-rij kb-kalender-kop" role="row">
          <span role="columnheader" class="kb-kalender-label"></span>
          @foreach($maandNamen as $i => $m)
            <span role="columnheader" @class(['kb-kalender-maand', 'is-nu' => $i + 1 === $huidigeMaand])>{{ $m }}</span>
          @endforeach
        </div>
        @foreach($block['rijen'] ?? [] as $rij)
          <div class="kb-kalender-rij" role="row">
            <span role="rowheader" class="kb-kalender-label">{{ $rij['label'] ?? '' }}</span>
            @for($m = 1; $m <= 12; $m++)
              @php $aan = in_array($m, $rij['maanden'] ?? [], true); @endphp
              <span role="cell" @class(['kb-kalender-cel', 'is-aan' => $aan, 'kb-kleur-'.($rij['kleur'] ?? 'groen') => $aan, 'is-nu' => $m === $huidigeMaand]) aria-label="{{ $maandNamen[$m - 1] }}: {{ $aan ? 'ja' : 'nee' }}"></span>
            @endfor
          </div>
        @endforeach
      </div>
      @if(!empty($block['noot']))<figcaption>{{ $block['noot'] }}</figcaption>@endif
    </figure>
    @break

  @case('maanden')
    @if(!empty($block['foto']))
      <figure class="kb-sectie-foto">
        <x-artikel-picture :id="$block['foto']" sizes="(max-width: 760px) 100vw, 56rem" />
      </figure>
    @endif
    <ol class="kb-maanden">
      @foreach($block['items'] ?? [] as $i => $item)
        <li @class(['kb-maand', 'is-nu' => $i + 1 === $huidigeMaand])>
          <p class="kb-maand-naam">{{ $item['maand'] ?? '' }}@if($i + 1 === $huidigeMaand) <span class="kb-nu-label">nu</span>@endif</p>
          <p>{{ $item['tekst'] ?? '' }}</p>
        </li>
      @endforeach
    </ol>
    @break

  @case('soorten')
    @if(!empty($block['titel']))<h3 class="kb-soorten-titel">{{ $block['titel'] }}</h3>@endif
    <ul class="kb-soorten">
      @foreach($block['items'] ?? [] as $soort)
        <li>
          <a href="{{ $soort['url'] }}">
            <img src="{{ $soort['foto']['url'] }}" alt="{{ $soort['foto']['alt'] }}" width="320" height="240" loading="lazy" decoding="async">
            <span class="kb-soort-naam">{{ $soort['naam'] }}</span>
            @if($soort['kort'] !== '')<span class="kb-soort-kort">{{ $soort['kort'] }}</span>@endif
          </a>
        </li>
      @endforeach
    </ul>
    @php $metFoto = collect($block['items'] ?? [])->reject(fn ($s) => $s['foto']['is_fallback']); @endphp
    @if($metFoto->isNotEmpty())
      <p class="kb-credits">Foto’s via Wikimedia Commons:
        @foreach($metFoto as $s)
          {{ $s['naam'] }} © <a href="{{ $s['foto']['bron_url'] }}" rel="noopener noreferrer">{{ $s['foto']['auteur'] }}</a> (<a href="{{ $s['foto']['licentie_url'] }}" rel="noopener noreferrer license">{{ $s['foto']['licentie'] }}</a>)@if(! $loop->last), @endif
        @endforeach
      </p>
    @endif
    @break

  @case('videos')
    @if(!empty($block['titel']))<h2 id="{{ \Illuminate\Support\Str::slug($block['titel']) }}">{{ $block['titel'] }}</h2>@endif
    @if(!empty($block['intro']))<p>{{ $block['intro'] }}</p>@endif
    <div class="kb-videos">
      @foreach($block['items'] ?? [] as $video)
        @php $vid = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($video['id'] ?? '')); @endphp
        <figure class="kb-video">
          <div class="kb-video-frame" data-video-id="{{ $vid }}" data-video-titel="{{ $video['titel'] ?? '' }}">
            <a class="kb-video-start" href="https://www.youtube.com/watch?v={{ $vid }}" rel="noopener noreferrer" target="_blank">
              @if(!empty($video['poster']))
                <x-artikel-picture :id="$video['poster']" class="kb-video-poster" sizes="(max-width: 759px) 100vw, 28rem" :decorative="true" />
              @endif
              <span class="kb-video-play" aria-hidden="true"><svg viewBox="0 0 68 48" width="68" height="48"><path d="M66.5 7.7c-.8-2.9-3-5.2-5.9-6C55.3.2 34 .2 34 .2S12.7.2 7.4 1.7c-2.9.8-5.1 3.1-5.9 6C0 13 0 24 0 24s0 11 1.5 16.3c.8 2.9 3 5.2 5.9 6C12.7 47.8 34 47.8 34 47.8s21.3 0 26.6-1.5c2.9-.8 5.1-3.1 5.9-6C68 35 68 24 68 24s0-11-1.5-16.3z" fill="#e8833a"/><path d="M45 24 27 14v20z" fill="#fff"/></svg></span>
              <span class="kb-video-scrim" aria-hidden="true"></span>
              <span class="kb-video-titel">{{ $video['titel'] ?? '' }}</span>
              <span class="kb-video-kanaal">{{ $video['kanaal'] ?? 'YouTube' }}</span>
            </a>
          </div>
        </figure>
      @endforeach
    </div>
    <p class="kb-credits">Video’s laden pas als je op afspelen klikt. Dan maak je verbinding met YouTube (Google), zonder cookies voor advertenties (youtube-nocookie.com).</p>
    @break

  @case('tabel')
    @php
      $koppen = is_array($block['koppen'] ?? null) ? $block['koppen'] : [];
      $rijen = is_array($block['rijen'] ?? null) ? $block['rijen'] : [];
    @endphp
    @if($koppen !== [] && $rijen !== [])
      @php $tabelAnkers = is_array($block['ankers'] ?? null) ? $block['ankers'] : []; $tabelKaarten = !empty($block['kaarten']); @endphp
      <div @class(['table-scroll', 'table-scroll--kaarten' => $tabelKaarten]) role="region" aria-label="{{ $block['aria'] ?? ($block['titel'] ?? 'Tabel') }}" tabindex="0">
        <table @class(['table', 'stektips-table', 'kb-tabel', 'kb-tabel--kaarten' => $tabelKaarten])>
          <thead>
            <tr>
              @foreach($koppen as $kop)
                <th scope="col">{{ $kop }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach($rijen as $rijNr => $rij)
              @if(is_array($rij))
                <tr>
                  @foreach($rij as $i => $cel)
                    @if($i === 0)
                      <th scope="row">
                        @if(!empty($tabelAnkers[$rijNr]) && preg_match('/^[a-z0-9-]+$/', (string) $tabelAnkers[$rijNr]))
                          <a href="#{{ $tabelAnkers[$rijNr] }}">{{ $cel }}</a>
                        @else
                          {{ $cel }}
                        @endif
                      </th>
                    @elseif($cel === '—' || $cel === '')
                      <td class="kb-cel-leeg" data-label="{{ $koppen[$i] ?? '' }}">—</td>
                    @else
                      <td data-label="{{ $koppen[$i] ?? '' }}">{{ $cel }}</td>
                    @endif
                  @endforeach
                </tr>
              @endif
            @endforeach
          </tbody>
        </table>
      </div>
      @if(!empty($block['noot']))
        <p class="kb-tabel-noot">{{ $block['noot'] }}</p>
      @endif
    @endif
    @break

  @case('tekening')
    {{-- Placeholder tot er een echte tekening is: zet «foto» (artikel-foto-id) of «src» om te wisselen. --}}
    @php
      $bijschrift = (string) ($block['bijschrift'] ?? $block['alt'] ?? '');
      $alt = (string) ($block['alt'] ?? $bijschrift);
      $tekeningId = preg_replace('/[^a-z0-9-]+/', '', strtolower((string) ($block['id'] ?? 'tekening'))) ?: 'tekening';
      $tekeningSrc = (!empty($block['src']) && is_string($block['src']) && str_starts_with($block['src'], '/assets/') && ! str_contains($block['src'], '..'))
          ? (string) $block['src']
          : '';
      $vergroot = !empty($block['vergroot']) && $tekeningSrc !== '';
      $legenda = is_array($block['legenda'] ?? null) ? $block['legenda'] : [];
    @endphp
    <figure class="kb-tekening" data-tekening="{{ $tekeningId }}">
      @if(!empty($block['foto']))
        <x-artikel-picture :id="$block['foto']" sizes="(max-width: 760px) 100vw, 42rem" />
      @elseif($tekeningSrc !== '')
        @if($vergroot)
          <a class="kb-tekening-vergroot" href="{{ $tekeningSrc }}" target="_blank" rel="noopener noreferrer">
            <img src="{{ $tekeningSrc }}" alt="{{ $alt }}" loading="lazy" decoding="async" width="800" height="450">
            <span class="kb-tekening-vergroot-hint">Bekijk groot</span>
          </a>
        @else
          <img src="{{ $tekeningSrc }}" alt="{{ $alt }}" loading="lazy" decoding="async" width="800" height="450">
        @endif
      @else
        <div class="kb-tekening-placeholder" role="img" aria-label="{{ $alt !== '' ? $alt : 'Tekening volgt later' }}">
          <span class="kb-tekening-label">Tekening volgt</span>
          @if($alt !== '')
            <span class="kb-tekening-beschrijving">{{ $alt }}</span>
          @endif
        </div>
      @endif
      @if($legenda !== [])
        <dl class="kb-tekening-legenda">
          @foreach($legenda as $rij)
            @if(!is_array($rij))
              @continue
            @endif
            @php
              $legendaNaam = trim((string) ($rij['naam'] ?? ''));
              $legendaDetail = trim((string) ($rij['detail'] ?? ''));
            @endphp
            @if($legendaNaam === '')
              @continue
            @endif
            <div class="kb-tekening-legenda-rij">
              <dt>{{ $legendaNaam }}</dt>
              @if($legendaDetail !== '')
                <dd>{{ $legendaDetail }}</dd>
              @endif
            </div>
          @endforeach
        </dl>
      @endif
      @if($bijschrift !== '')
        <figcaption>{{ $bijschrift }}</figcaption>
      @endif
    </figure>
    @break
@endswitch

{{-- 1.0.28: formularul de recenzie (refolosit pe produs, pe prima pagină și pe pagina de invitație după comandă).
     Parametri: $rp (Product|null), $fid (prefix unic pentru id-uri), opțional $code (codul invitației) și $prefillName. --}}
        <form method="post" action="/recenzii/" class="form" novalidate>
            @csrf
            @if ($rp)<input type="hidden" name="produs" value="{{ $rp->id }}">@endif
            @if (! empty($code))<input type="hidden" name="cod" value="{{ $code }}">@endif
            <fieldset class="stars-input">
                <legend>Nota dumneavoastră</legend>
                <div class="stars-input__row">
                    @foreach ([5, 4, 3, 2, 1] as $n)
                        <input type="radio" id="{{ $fid }}-nota-{{ $n }}" name="nota" value="{{ $n }}" @checked((int) old('nota') === $n) required>
                        <label for="{{ $fid }}-nota-{{ $n }}" title="{{ $n }} {{ $n === 1 ? 'stea' : 'stele' }}"><x-site.icon name="star" :size="30" /><span class="sr-only">{{ $n }} {{ $n === 1 ? 'stea' : 'stele' }}</span></label>
                    @endforeach
                </div>
            </fieldset>
            <div class="field"><label for="{{ $fid }}-titlu">Titlu <span class="hint">(opțional)</span></label><input id="{{ $fid }}-titlu" name="titlu" maxlength="120" value="{{ old('titlu') }}"></div>
            <div class="field"><label for="{{ $fid }}-mesaj">{{ $rp ? 'Cum vi se pare rama?' : 'Cum a fost experiența cu Optoplus?' }}</label><textarea id="{{ $fid }}-mesaj" name="mesaj" rows="4" minlength="10" maxlength="2000" required>{{ old('mesaj') }}</textarea></div>
            <div class="grid-2">
                <div class="field"><label for="{{ $fid }}-nume">Numele</label><input id="{{ $fid }}-nume" name="nume" autocomplete="given-name" maxlength="80" required value="{{ old('nume', $prefillName ?? '') }}"><span class="hint">Pe site apare doar prenumele și inițiala numelui.</span></div>
                @if (empty($code))
                <div class="field"><label for="{{ $fid }}-email">Email <span class="hint">(opțional, nu se afișează)</span></label><input id="{{ $fid }}-email" type="email" name="email" autocomplete="email" maxlength="190" value="{{ old('email') }}"><span class="hint">Dacă este emailul cu care ați comandat, recenzia primește eticheta „Cumpărare verificată”.</span></div>
                @endif
            </div>
            <div class="hp" aria-hidden="true"><label for="{{ $fid }}-website">Nu completați acest câmp</label><input id="{{ $fid }}-website" name="website" tabindex="-1" autocomplete="off"></div>
            <label class="check"><input type="checkbox" name="acord" value="1" required @checked(old('acord'))><span>Sunt de acord ca recenzia să fie publicată pe site (cu prenumele meu). Detalii în <a href="/politica-de-confidentialitate/">politica de confidențialitate</a>.</span></label>
            <button class="btn btn--primary" type="submit">Trimite recenzia</button>
        </form>

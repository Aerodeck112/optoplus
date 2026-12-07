@props(['made' => false, 'stock' => false, 'supplier' => null, 'long' => false])
{{-- 1.0.28: proveniența lentilei, fără să inducem în eroare: produsă în laboratorul Optoplus (doar lentilele speciale),
     din stocul existent sau de la alt producător. --}}
@if ($made)<span {{ $attributes->merge(['class' => 'tag tag--lab']) }}><x-site.icon name="lab" :size="16" />{{ $long ? 'Lentilă specială, produsă în laboratorul Optoplus' : 'Produsă de noi' }}</span>
@elseif ($stock)<span {{ $attributes->merge(['class' => 'tag tag--stock']) }}><x-site.icon name="check" :size="16" />Stoc existent</span>
@elseif ($supplier !== false)<span {{ $attributes->merge(['class' => 'tag']) }}>Producător: {{ $supplier ?: 'terț' }}</span>
@endif

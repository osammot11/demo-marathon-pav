{{-- Scelta della gara in cima al pannello. $current: slug della gara, oppure null per il circuito. --}}
<div class="event-picker"><label>{{ __($translationKey.'ci_pick') }}
    <select data-event-select autocomplete="off">
        <option value="{{ $urls['circuit'] }}" @selected($current === null)>{{ __($translationKey.'ci_pick_all') }}</option>
        @foreach($events as $event)<option value="{{ $urls['office'] }}?gara={{ $event['slug'] }}" @selected($current === $event['slug'])>{{ $event['name'] }}</option>@endforeach
    </select></label></div>

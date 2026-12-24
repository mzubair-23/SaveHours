{{-- Plain-text copy for mail apps that do not show HTML, so values are not escaped --}}
{!! $heading !!}

@foreach ($rows as $label => $value)
{!! $label !!}: {!! $value !!}
@endforeach
@foreach ($long as $label => $value)

{!! $label !!}:
{!! $value !!}
@endforeach

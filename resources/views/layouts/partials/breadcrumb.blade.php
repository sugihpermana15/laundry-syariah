{{-- layouts/partials/breadcrumb.blade.php --}}
<ol class="breadcrumb mb-0">
  @foreach ($items as $item)
    <li class="breadcrumb-item {{ $loop->last ? 'active' : '' }}">
      @if (!$loop->last)
        <a href="{{ $item['url'] ?? '#' }}">{{ $item['label'] }}</a>
      @else
        {{ $item['label'] }}
      @endif
    </li>
  @endforeach
</ol>
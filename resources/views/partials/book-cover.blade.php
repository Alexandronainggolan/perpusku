@php $palette = ['#7a4a21', '#2f6f5e', '#8a3b3b', '#3b5a8a', '#6b5b95']; @endphp
@if ($book->coverUrl())
    <img src="{{ $book->coverUrl() }}" alt="Sampul {{ $book->title }}"
         style="width:100%;height:{{ $height }}px;object-fit:cover;object-position:top;border-radius:14px 14px 0 0">
@else
    <div class="book-cover"
         style="height:{{ $height }}px;background:{{ $palette[$book->id % count($palette)] }}">
        {{ mb_strtoupper(mb_substr($book->title, 0, 1)) }}
    </div>
@endif
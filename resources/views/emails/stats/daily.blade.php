<h1>Статистика сайта за день</h1>

<p>Просмотров новостей: {{ $articleViews }}</p>
<p>Новых комментариев: {{ $newComments }}</p>

@if ($articleViewCounts)
    <h2>Просмотры по статьям</h2>
    <ul>
        @foreach ($articleViewCounts as $url => $count)
            <li>{{ $url }}: {{ $count }}</li>
        @endforeach
    </ul>
@endif

@props(['items' => []])
{{-- Where this page sits (Home › Services › …); the same trail goes to Google as BreadcrumbList --}}
<nav class="x-crumbs" aria-label="{{ app()->getLocale() === 'ar' ? 'مسار الصفحة' : 'Breadcrumb' }}">
    <ol>
        @foreach($items as $i => [$name, $href])
            <li>@if($i < count($items) - 1)<a href="{{ $href }}">{{ $name }}</a>@else<span aria-current="page">{{ $name }}</span>@endif</li>
        @endforeach
    </ol>
</nav>

@php
    $url = $getState();
        $videoId = basename(parse_url($url, PHP_URL_PATH));
        $videoQuery = basename(parse_url($url, PHP_URL_QUERY));
//$videoQuery = "TjbvH9LO6N9KX4i7";

        $fullLink = "https://www.youtube.com/embed/". $videoId."?".$videoQuery;

@endphp

<x-dynamic-component
    :component="$getEntryWrapperView()"
    :entry="$entry"
>
    <div {{ $getExtraAttributeBag() }}>
        <div class="flex justify-center items-center">
            <iframe width="1024" height="512"
                    src="{{$fullLink}}"
                    title="YouTube video player"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen></iframe>

        </div>

    </div>
</x-dynamic-component>

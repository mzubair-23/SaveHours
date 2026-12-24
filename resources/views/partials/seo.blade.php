@if ($seo = App\Support\Seo::current())
  <title>{{ $seo['title'] }}</title>
  <meta name="description" content="{{ $seo['description'] }}">
  <meta name="robots" content="index, follow, max-image-preview:large">
  <link rel="canonical" href="{{ $seo['url'] }}">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="SaveHours">
  <meta property="og:locale" content="en_GB">
  <meta property="og:title" content="{{ $seo['title'] }}">
  <meta property="og:description" content="{{ $seo['description'] }}">
  <meta property="og:url" content="{{ $seo['url'] }}">
  <meta property="og:image" content="{{ $seo['image'] }}">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="SaveHours: simplify your work, make every hour count">
  <meta name="twitter:card" content="summary_large_image">
  <script type="application/ld+json">{!! $seo['schema'] !!}</script>
@else
  <title>Page not found | SaveHours</title>
  <meta name="robots" content="noindex">
@endif

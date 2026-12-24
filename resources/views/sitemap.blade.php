{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach (array_keys(config('seo.pages')) as $name)
  <url><loc>{{ App\Support\Seo::url($name) }}</loc></url>
@endforeach
</urlset>

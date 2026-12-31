@php
  $locations = [
    'countries' => ['label' => $countriesLabel ?? 'Total Countries', 'color' => 'info', 'icon' => 'fa-globe-americas', 'link' => 'View countries'],
    'states' => ['label' => 'Total States', 'color' => 'success', 'icon' => 'fa-map-marked-alt', 'link' => 'View states'],
    'cities' => ['label' => 'Total Cities', 'color' => 'warning', 'icon' => 'fa-city', 'link' => 'View cities'],
  ];
@endphp

<div class="row" aria-label="Location totals" role="group">
  @foreach($totals as $key => $total)
    @php
      $card = $locations[$key];
      $routeName = 'admin.'.$key.'.index';
      $target = request()->routeIs($routeName) ? '#'.$key.'DataTable' : route($routeName);
    @endphp
    <div class="col-12 col-sm-6 col-lg-4">
      <div class="small-box bg-{{ $card['color'] }}">
        <div class="inner">
          <h3>{{ number_format($total) }}</h3>
          <p>{{ $card['label'] }}</p>
        </div>
        <div class="icon" aria-hidden="true"><i class="fas {{ $card['icon'] }}"></i></div>
        <a class="small-box-footer" href="{{ $target }}">
          {{ $card['link'] }} <i class="fas fa-arrow-circle-right ms-1" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  @endforeach
</div>

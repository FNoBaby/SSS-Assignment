@extends('layouts.main')

@section('title', $component->name)

@section('content')
  <h1>{{ $component->name }}</h1>

  <div class="card">
    <div class="card-body">
      <dl class="row mb-0">
        <dt class="col-sm-3">Category</dt>
        <dd class="col-sm-9">{{ $component->category->name }}</dd>

        <dt class="col-sm-3">Socket</dt>
        <dd class="col-sm-9">{{ $component->socket ?? '—' }}</dd>

        <dt class="col-sm-3">Price</dt>
        <dd class="col-sm-9">{{ $component->formatted_price }}</dd>

        <dt class="col-sm-3">Used in</dt>
        <dd class="col-sm-9 mb-0">
          @forelse ($component->buildItems as $item)
            <div>{{ $item->build->name }}</div>
          @empty
            Not used in any build
          @endforelse
        </dd>
      </dl>
    </div>
  </div>

  <a href="{{ route('components.index') }}" class="d-inline-block mt-4">Back to catalogue</a>
@endsection

@extends('layouts.main')

@section('title', 'Catalogue')

@section('content')
  <h1>Catalogue</h1>
  <p class="text-muted">Sample prices in euros.</p>

  <div class="card">
    <div class="card-body">
      @if ($components->count())
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th scope="col">Name</th>
                <th scope="col">Category</th>
                <th scope="col">Socket</th>
                <th scope="col" class="text-right">Price</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($components as $component)
                <tr>
                  <td><a href="{{ route('components.show', $component) }}">{{ $component->name }}</a></td>
                  <td>{{ $component->category->name }}</td>
                  <td>{{ $component->socket ?? '—' }}</td>
                  <td class="text-right">{{ $component->formatted_price }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <p class="mb-0">No parts in the catalogue yet.</p>
      @endif
    </div>
  </div>
@endsection

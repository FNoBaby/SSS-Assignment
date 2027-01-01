@extends('layouts.main')

@section('title', 'Catalogue')

@section('content')
  <h1>Catalogue</h1>
  <p class="text-muted">Sample prices in euros.</p>

  <form action="{{ route('components.index') }}" method="GET" class="form-row align-items-end mb-4">
    <div class="form-group col-md-4">
      <label for="category">Category</label>
      <select name="category" id="category" class="form-control">
        <option value="">All categories</option>
        @foreach ($categories as $option)
          <option value="{{ $option->slug }}" @selected($category?->id === $option->id)>{{ $option->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="form-group col-6 col-md-3">
      <label for="sort">Sort by</label>
      <select name="sort" id="sort" class="form-control">
        <option value="name" @selected($sort === 'name')>Name</option>
        <option value="price" @selected($sort === 'price')>Price</option>
      </select>
    </div>
    <div class="form-group col-6 col-md-3">
      <label for="direction">Order</label>
      <select name="direction" id="direction" class="form-control">
        <option value="asc" @selected($direction === 'asc')>Ascending</option>
        <option value="desc" @selected($direction === 'desc')>Descending</option>
      </select>
    </div>
    <div class="form-group col-md-2">
      <button type="submit" class="btn btn-primary btn-block">Apply</button>
    </div>
  </form>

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
        <p class="mb-0">No parts found.</p>
      @endif
    </div>
  </div>
@endsection

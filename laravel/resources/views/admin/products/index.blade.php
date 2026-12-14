@extends('admin.layout')

@section('title', 'Products')

@section('content')
<h1>Products</h1>
<p>Create, edit, publish and remove the sarees shown in your shop.</p>

<div class="toolbar">
  <form method="GET" class="grow" style="display:flex;gap:10px;flex-wrap:wrap">
    <input type="search" name="q" value="{{ $q }}" placeholder="Search name or SKU…" style="max-width:260px">
    <select name="category_id" style="max-width:200px">
      <option value="">All categories</option>
      @foreach($categories as $c)
        <option value="{{ $c->id }}" @selected((string) $categoryId === (string) $c->id)>{{ $c->name }}</option>
      @endforeach
    </select>
    <button class="btn ghost" type="submit">Filter</button>
  </form>
  <a class="btn" href="{{ route('admin.products.create') }}">+ New product</a>
</div>

@if($products->isEmpty())
  <div class="empty">No products match — <a href="{{ route('admin.products.create') }}">add one</a>.</div>
@else
<table>
  <thead>
    <tr><th></th><th>Name</th><th>SKU</th><th>Category</th><th class="num">Price</th><th class="num">Stock</th><th>Status</th><th></th></tr>
  </thead>
  <tbody>
  @foreach($products as $p)
    <tr>
      <td>@if($p->image)<img class="thumb" src="{{ $p->image }}" alt="">@endif</td>
      <td>
        <a href="{{ route('admin.products.edit', $p) }}">{{ $p->name }}</a>
        @if($p->is_featured)<span class="tag gold">Featured</span>@endif
        @if($p->is_new)<span class="tag gold">New</span>@endif
      </td>
      <td class="mono">{{ $p->sku }}</td>
      <td class="muted">{{ $p->category?->name ?? '—' }}</td>
      <td class="num">₹{{ number_format($p->price) }}</td>
      <td class="num">{{ $p->quantity }}</td>
      <td><span class="tag {{ $p->status ? 'on' : 'off' }}">{{ $p->status ? 'Live' : 'Draft' }}</span></td>
      <td class="actions">
        <a class="btn ghost sm" href="{{ route('admin.products.edit', $p) }}">Edit</a>
        @if($p->status)
          <a class="btn ghost sm" href="{{ route('product.show', $p->sku) }}" target="_blank" rel="noopener"
             title="Open the live product page in a new tab">View ↗</a>
        @endif
        <form method="POST" action="{{ route('admin.products.destroy', $p) }}" style="display:inline"
              onsubmit="return confirm('Delete “{{ $p->name }}” and its images?')">
          @csrf @method('DELETE')
          <button class="btn danger sm" type="submit">Delete</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>

{{ $products->links() }}
@endif
@endsection

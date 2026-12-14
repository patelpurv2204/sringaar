@extends('admin.layout')

@section('title', 'Categories')

@section('content')
<h1>Categories</h1>
<p>Categories drive the shop filter chips and the footer links.</p>

<div class="toolbar">
  <div class="grow"></div>
  <a class="btn" href="{{ route('admin.categories.create') }}">+ New category</a>
</div>

@if($categories->isEmpty())
  <div class="empty">No categories yet — <a href="{{ route('admin.categories.create') }}">add one</a>.</div>
@else
<table>
  <thead>
    <tr><th></th><th>Name</th><th>Slug</th><th class="num">Products</th><th class="num">Order</th><th>Status</th><th></th></tr>
  </thead>
  <tbody>
  @foreach($categories as $c)
    <tr>
      <td>@if($c->image)<img class="thumb" src="{{ $c->image }}" alt="" style="height:46px">@endif</td>
      <td><a href="{{ route('admin.categories.edit', $c) }}">{{ $c->name }}</a></td>
      <td class="mono">{{ $c->slug }}</td>
      <td class="num">{{ $c->products_count }}</td>
      <td class="num">{{ $c->item_no }}</td>
      <td><span class="tag {{ $c->status ? 'on' : 'off' }}">{{ $c->status ? 'Live' : 'Hidden' }}</span></td>
      <td class="actions">
        <a class="btn ghost sm" href="{{ route('admin.categories.edit', $c) }}">Edit</a>
        <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" style="display:inline"
              onsubmit="return confirm('Delete “{{ $c->name }}”? Its products will also be deleted.')">
          @csrf @method('DELETE')
          <button class="btn danger sm" type="submit">Delete</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
@endif
@endsection

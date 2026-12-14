@extends('admin.layout')

@section('title', 'Collection Bands')

@section('content')
<h1>Collection bands</h1>
<p>The alternating image + text sections on the collections page.</p>

<div class="toolbar">
  <div class="grow"></div>
  <a class="btn" href="{{ route('admin.collection-bands.create') }}">+ New band</a>
</div>

@if($bands->isEmpty())
  <div class="empty">No collection bands yet — <a href="{{ route('admin.collection-bands.create') }}">add one</a>.</div>
@else
<table>
  <thead>
    <tr><th></th><th>Title</th><th>Eyebrow</th><th>Link</th><th class="num">Order</th><th>Status</th><th></th></tr>
  </thead>
  <tbody>
  @foreach($bands as $b)
    <tr>
      <td>@if($b->image)<img class="thumb" src="{{ $b->image }}" alt="" style="height:46px">@endif</td>
      <td><a href="{{ route('admin.collection-bands.edit', $b) }}">{{ $b->title }}</a></td>
      <td class="muted">{{ $b->eyebrow }}</td>
      <td class="mono">{{ $b->link_url }}</td>
      <td class="num">{{ $b->sort_order }}</td>
      <td>
        <span class="tag {{ $b->is_active ? 'on' : 'off' }}">{{ $b->is_active ? 'Active' : 'Hidden' }}</span>
        @if($b->flip)<span class="tag">flipped</span>@endif
      </td>
      <td class="actions">
        <a class="btn ghost sm" href="{{ route('admin.collection-bands.edit', $b) }}">Edit</a>
        <form method="POST" action="{{ route('admin.collection-bands.destroy', $b) }}" style="display:inline"
              onsubmit="return confirm('Delete “{{ $b->title }}”?')">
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

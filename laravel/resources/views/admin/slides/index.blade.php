@extends('admin.layout')

@section('title', 'Hero Slides')

@section('content')
<h1>Hero slides</h1>
<p>The full-screen slider at the top of the home page. Order is controlled by “sort”.</p>

<div class="toolbar">
  <div class="grow"></div>
  <a class="btn" href="{{ route('admin.hero-slides.create') }}">+ New slide</a>
</div>

@if($slides->isEmpty())
  <div class="empty">No slides yet — the hero is empty. <a href="{{ route('admin.hero-slides.create') }}">Add a slide</a>.</div>
@else
<table>
  <thead>
    <tr><th></th><th>Label</th><th class="num">Order</th><th>Status</th><th></th></tr>
  </thead>
  <tbody>
  @foreach($slides as $s)
    <tr>
      <td>@if($s->image)<img class="thumb" src="{{ $s->image }}" alt="" style="height:46px">@endif</td>
      <td>{{ $s->label }}</td>
      <td class="num">{{ $s->sort_order }}</td>
      <td><span class="tag {{ $s->is_active ? 'on' : 'off' }}">{{ $s->is_active ? 'Active' : 'Hidden' }}</span></td>
      <td class="actions">
        <a class="btn ghost sm" href="{{ route('admin.hero-slides.edit', $s) }}">Edit</a>
        <form method="POST" action="{{ route('admin.hero-slides.destroy', $s) }}" style="display:inline"
              onsubmit="return confirm('Delete this slide?')">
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

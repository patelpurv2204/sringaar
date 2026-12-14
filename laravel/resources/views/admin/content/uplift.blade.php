@extends('admin.layout')

@section('title', 'International delivery pricing')

@section('content')
<h1>International delivery pricing</h1>
<p>
  When a customer from outside India places an order, the base INR price is increased by the
  percentage below and a flat shipping charge is added. India deliveries are not affected.
  Changes take effect immediately everywhere on the storefront.
</p>

<form method="POST" action="{{ route('admin.uplift.update') }}" novalidate>
  @csrf

  <div class="field">
    <label for="uplift_pct">Markup percentage <span class="req">*</span></label>
    <div class="field-row">
      <input id="uplift_pct"
             name="uplift_pct"
             type="number"
             min="0"
             max="100"
             step="0.1"
             value="{{ $pct }}"
             required>
      <span class="field-suffix">% (of base price)</span>
    </div>
    @error('uplift_pct')
    <p class="err">{{ $message }}</p>
    @enderror
  </div>

  <div class="field">
    <label for="uplift_ship">Flat shipping charge <span class="req">*</span></label>
    <div class="field-row">
      <input id="uplift_ship"
             name="uplift_ship"
             type="number"
             min="0"
             max="99999"
             step="1"
             value="{{ $ship }}"
             required>
      <span class="field-suffix">INR (added per order)</span>
    </div>
    @error('uplift_ship')
    <p class="err">{{ $message }}</p>
    @enderror
  </div>

  <p class="calc">
    Order total × (1 + <span id="calcPct">{{ $pct }}</span>%) + <span id="calcShip">{{ $ship }}</span> INR
    → calculate for a sample amount:
    <input id="calcSample" type="number" min="0" value="10000" style="width:90px;margin:0 6px">
    <span id="calcResult">₹ 11,200</span>
  </p>

  <button type="submit" class="btn-gold">Save international delivery pricing</button>
</form>

<script>
(function(){
  var pctInput  = document.getElementById('uplift_pct');
  var shipInput = document.getElementById('uplift_ship');
  var sample    = document.getElementById('calcSample');
  var result    = document.getElementById('calcResult');

  function render(){
    var p = parseFloat(pctInput.value) || 0;
    var s = parseFloat(shipInput.value) || 0;
    var base = parseInt(sample.value, 10) || 0;
    var marked = base * (1 + p / 100);
    var total = Math.ceil(marked) + s;
    document.getElementById('calcPct').textContent = p;
    document.getElementById('calcShip').textContent = s;
    result.textContent = '\u20B9 ' + total.toLocaleString('en-IN');
  }
  [pctInput, shipInput, sample].forEach(function(el){ el.addEventListener('input', render); });
  render();
})();
</script>
@endsection

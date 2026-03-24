{{-- @dd($p1) --}}

 <h1>O primeiro valor é: {{$p1}}</h1>
 <h1>O segundo valor é: {{$p2}}</h1>

@if ($p1 < 0 || $p2 < 0 )
  <h1>Nâo é permito valor menor que zero</h1>
@elseif($p1 == 0 || $p2 == 0)
  <h1>Não é permitido igual a 0</h1>

@else
  <h1>O resultado é {{$p1 + $p2}}</h1>
@endif
<h4>CALCULADORA</h4>
<h2>SUMA</h2>
<form action="{{ route('suma') }}" method="POST">
    @csrf
    <input type="number" name="numero1">
    <input type="number" name="numero2">
    <button type="submit">Sumar</button>
</form>
<h2>RESTA</h2>
<form action="{{ route('resta') }}" method="POST">
    @csrf
    <input type="number" name="numero1">
    <input type="number" name="numero2">
    <button type="submit">Restar</button>
</form>
<h2>MULTIPLICACIÓN</h2>
<form action="{{ route('multiplicacion') }}" method="POST">
    @csrf
    <input type="number" name="numero1">
    <input type="number" name="numero2">
    <button type="submit">Multiplicar</button>
</form>
<h2>DIVISIÓN</h2>
<form action="{{ route('division') }}" method="POST">
    @csrf
    <input type="number" name="numero1">
    <input type="number" name="numero2">
    <button type="submit">Dividir</button>
</form>
<h2>ECUACIÓN CUADRÁTICA</h2>
<form action="{{ route('cuadratica') }}" method="POST">
    @csrf
    <input type="number" name="a" step="any" placeholder="a">
    <input type="number" name="b" step="any" placeholder="b">
    <input type="number" name="c" step="any" placeholder="c">
    <button type="submit">Resolver</button>
</form>
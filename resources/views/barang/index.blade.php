<html>
<head>
    <title>List Barang Rental</title>
</head>
<body>

<h1>Daftar Barang Rental</h1>

<ul>
    @foreach($barang as $item)
        <li>{{ $item['id'] }} - {{ $item['nama'] }}</li>
    @endforeach
</ul>

</body>
</html>
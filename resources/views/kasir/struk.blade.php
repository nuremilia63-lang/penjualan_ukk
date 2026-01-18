<!DOCTYPE html>
<html>
<head>
    <style>
        body { 
            font-family: monospace; 
            font-size: 12px; 
        }
        .center { text-align: center; }
        .right { text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; vertical-align: top; }
        .line { border-top: 1px dashed #000; margin: 6px 0; }
        .small { font-size: 10px; }
    </style>
</head>
<body>

<div class="center">
    <strong>TOKO 17</strong><br>
    Jalan Raya No. 123<br>
    Telp: 0812-345-678
</div>

<div class="line"></div>

<table>
<tr>
    <td>ID Transaksi</td>
    <td class="right">{{ $transaksi->id_transaksi }}</td>
</tr>
<tr>
    <td>Tanggal</td>
    <td class="right">{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d-m-Y H:i') }}</td>
</tr>
<tr>
    <td>Kasir</td>
    <td class="right">{{ auth()->user()->name ?? '-' }}</td>
</tr>
<tr>
    <td>Metode</td>
    <td class="right">{{ $transaksi->metode_pembayaran ?? 'Tunai' }}</td>
</tr>
</table>

<div class="line"></div>

<table>
<tr>
    <td><strong>Item</strong></td>
    <td class="right"><strong>Total</strong></td>
</tr>

@php $totalItem = 0; @endphp
@foreach ($detailTransaksi as $item)
@php $subtotal = $item->jumlah * $item->barang->harga; $totalItem += $item->jumlah; @endphp
<tr>
    <td>
        {{ $item->barang->nama_barang }}<br>
        <span class="small">
            {{ $item->jumlah }} x Rp {{ number_format($item->barang->harga) }}
        </span>
    </td>
    <td class="right">
        Rp {{ number_format($subtotal) }}
    </td>
</tr>
@endforeach
</table>

<div class="line"></div>

<table>
<tr>
    <td>Total Item</td>
    <td class="right">{{ $totalItem }}</td>
</tr>
<tr>
    <td><strong>Total Belanja</strong></td>
    <td class="right"><strong>Rp {{ number_format($transaksi->total_bayar) }}</strong></td>
</tr>
<tr>
    <td>Bayar</td>
    <td class="right">Rp {{ number_format($transaksi->jumlah_bayar) }}</td>
</tr>
<tr>
    <td>Kembalian</td>
    <td class="right">Rp {{ number_format($transaksi->kembalian) }}</td>
</tr>
</table>

<div class="line"></div>

 <div class="center small">
    Follow Sosial Media Kami<br><br>
    📸 Instagram : @toko17<br>
    📘 Facebook  : Toko 17<br>
    🐦 Twitter/X : @toko17<br>
    🎵 TikTok    : @toko17
</div> 

<div class="line"></div>

<div class="center">
    Terima kasih sudah berbelanja 🙏<br>
    Barang yang sudah dibeli<br>
    tidak dapat dikembalikan
</div>

</body>
</html>

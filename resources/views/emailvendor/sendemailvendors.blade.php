<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email</title>
</head>
<body>
<p>Dear {{$data->supplier}}</p> 

<p>Berikut kami informasikan untuk detail invoice yang telah di bayarkan</p>

<b>Invoice</b>
<table border="1" style="width: 100%;border-collapse:collapse;">
    <th>No Invoice</th>
    <th>Nominal</th>
    @forelse ($data->invoice as $item)
        <tr>
            <td>{{ $item->no_invoice }}</td>
            <td style="text-align: right">Rp. {{ number_format($item->nominal_invoice) }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="2" style="text-align: center">Tidak ada data</td>
        </tr>
    @endforelse
</table>

{{-- <b>Pembayaran</b>
<table border="1">
    <th>Tanggal Bayar</th>
    <th>Nominal</th>
    @if (!empty($data->tanggal_bayar))
    <tr>
        <td>{{ date('d/m/Y', strtotime($data->tanggal_bayar)) }}</td>
        <td>{{ number_format($data->nominal) }}</td>
    </tr>
    @endif
    @if (!empty($data->tanggal_bayar2))
    <tr>
        <td>{{ date('d/m/Y', strtotime($data->tanggal_bayar2)) }}</td>
        <td>{{ number_format($data->nominal2) }}</td>
    </tr>
    @endif
    @if (!empty($data->tanggal_bayar3))
    <tr>
        <td>{{ date('d/m/Y', strtotime($data->tanggal_bayar3)) }}</td>
        <td>{{ number_format($data->nominal3) }}</td>
    </tr>
    @endif
</table> --}}

@if (!empty($data->note_email))
<p>Note</p>
    <p>{{ $data->note_email }}</p>
@endif

<p>Jika ada kendala, silahkan hubungi finance di email : <a href="mailto:finance1@unitamasarimas.co.id">finance1@unitamasarimas.co.id</a> atau di nomor <a href="tel:081291618114">081291618114</a></p>

<p><b>Best Regards,</b></p>
<b>Finance Unitama Sarimas</b>
</body>
</html>
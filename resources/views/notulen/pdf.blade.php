<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <title>Notulen Rapat</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:13px;
            color:#222;
            line-height:1.6;
        }

        .header{
            text-align:center;
            border-bottom:3px solid #000;
            padding-bottom:10px;
            margin-bottom:25px;
        }

        .header h2{
            margin:0;
        }

        .header h4{
            margin:3px;
            font-weight:normal;
        }

        .title{
            text-align:center;
            margin:25px 0;
            font-size:20px;
            font-weight:bold;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        td{
            padding:4px;
            vertical-align:top;
        }

        .section-title{
            background:#efefef;
            padding:8px;
            margin-top:18px;
            margin-bottom:8px;
            font-weight:bold;
            border-left:5px solid #0d6efd;
        }

        .box{
            border:1px solid #ddd;
            padding:10px;
            min-height:60px;
        }

        .footer{
            margin-top:70px;
        }

        .signature{
            width:45%;
            display:inline-block;
            text-align:center;
        }

        hr{
            margin:15px 0;
        }

    </style>

</head>

<body>

<div class="header">

    <h2>SMAN 1 KERUAK</h2>

    <h4>SISTEM INFORMASI RAPAT</h4>

    <small>
        Kabupaten Lombok Timur
    </small>

</div>

<div class="title">

    NOTULEN RAPAT

</div>

<table>

    <tr>

        <td width="170">Nomor</td>

        <td width="10">:</td>

        <td>
            NTL-{{ date('Y') }}-{{ str_pad($notulen->id,4,'0',STR_PAD_LEFT) }}
        </td>

    </tr>

    <tr>

        <td>Judul Rapat</td>

        <td>:</td>

        <td>{{ $notulen->rapat->judul }}</td>

    </tr>

    <tr>

        <td>Tanggal</td>

        <td>:</td>

        <td>

            {{ \Carbon\Carbon::parse($notulen->rapat->tanggal)->translatedFormat('d F Y') }}

        </td>

    </tr>

    <tr>

        <td>Jam</td>

        <td>:</td>

        <td>

            {{ $notulen->rapat->jam_mulai }}

            -

            {{ $notulen->rapat->jam_selesai }}

        </td>

    </tr>

    <tr>

        <td>Tempat</td>

        <td>:</td>

        <td>

            {{ $notulen->rapat->tempat }}

        </td>

    </tr>

    <tr>

        <td>Notulis</td>

        <td>:</td>

        <td>

            {{ $notulen->pembuat->nama }}

        </td>

    </tr>

</table>

<div class="section-title">

Agenda

</div>

<div class="box">

{!! nl2br(e($notulen->agenda)) !!}

</div>

<div class="section-title">

Isi Notulen

</div>

<div class="box">

{!! nl2br(e($notulen->isi)) !!}

</div>

<div class="section-title">

Keputusan Rapat

</div>

<div class="box">

{!! nl2br(e($notulen->keputusan)) !!}

</div>

@if($notulen->lampiran)

<div class="section-title">

Lampiran

</div>

<div class="box">

{{ basename($notulen->lampiran) }}

</div>

@endif

<div class="footer">

    <div class="signature">

        Mengetahui,

        <br><br>

        Kepala Sekolah

        <br><br><br><br>

        ______________________

    </div>

    <div class="signature" style="float:right;">

        Keruak,

        {{ now()->translatedFormat('d F Y') }}

        <br><br>

        Notulis

        <br><br><br><br>

        {{ $notulen->pembuat->nama }}

    </div>

</div>

</body>

</html>
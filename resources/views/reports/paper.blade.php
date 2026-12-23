<!doctype html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}" ><head><meta charset="UTF-8">
<title>Finance Planner | {{ $period }}</title>
<style>
@page{margin:82pt 38pt 62pt}
body{margin:0;color:#292542;font:9pt/1.35 "DejaVu Sans",sans-serif}
header,footer{position:fixed;left:0;right:0;color:#645d7b}
header{top:-58pt;border-bottom:1pt solid #ddd8ee;padding-bottom:10pt}
header img{vertical-align:middle;width:26pt;height:26pt;margin-right:6pt}
header b{font-size:14pt;color:#302448;vertical-align:middle}
header .owner{position:absolute;right:0;top:0;width:310pt;text-align:right;font-weight:bold;line-height:1.25;color:#302448;word-wrap:break-word}
header .period{font-size:9pt;color:#6242ba;margin-top:2pt}
footer{bottom:-35pt;border-top:1pt solid #ddd8ee;padding-top:8pt;font-size:8pt}
h1{font-size:22pt;letter-spacing:-.6pt;margin:0 0 3pt}
h2{font-size:13pt;margin:12pt 0 4pt;page-break-after:avoid}
p{margin:3pt 0 6pt;color:#655f78}
table{border-collapse:collapse;width:100%;table-layout:fixed}
th,td{text-align:left;vertical-align:top;padding:4pt 6pt;border-bottom:.5pt solid #e8e4f1;overflow-wrap:break-word;word-wrap:break-word}
th{background:#eee9fc;font-size:8pt;color:#54369c}
.right{text-align:right}
small,.small{color:#665f7a;font-size:8pt}
.metrics td{padding:11pt 9pt;background:#c9f2e1;border:none}
.metrics .net{color:white;background:#6742cf}
.metrics .due{background:#ffdfcd}
.metrics b{font-size:13pt;display:block;margin-top:4pt}
.note{background:#f6f3ff;padding:9pt 11pt;margin-top:10pt;page-break-inside:avoid}
.track{background:#eeeafa;height:6pt;margin-top:3pt}
.fill{background:#7756d8;height:6pt}
.journal{font-size:8pt}
.journal td{padding:6pt 4pt}
.journal tr:nth-child(even){background:#faf9fe}
.annual td,.annual th{padding:4pt 3pt;font-size:8pt}.annual tr:nth-child(even){background:#faf9fe}@if($useCjk)
body{font-family:PlannerSC,sans-serif}
@endif
@if(app()->getLocale()!=='en')
.annual th,.annual td{font-size:7pt;padding:3pt 2pt}
.metrics b{font-size:11pt}
footer{font-size:7pt}
@endif
@if(isset($month))
h2{margin:7pt 0 3pt} th,td{padding:3pt 5pt} .metrics td{padding:8pt} .journal thead{page-break-after:avoid}
@endif
</style></head><body>
@php
    $generatedAt = now();
    $owner = auth()->user()->name;
    $size = mb_strlen($owner) > 48 ? 7 : (mb_strlen($owner) > 32 ? 8 : 10);
@endphp
<header>
    <img src="{{ $logo }}" alt=""><b>Finance Planner</b>
    <div class="owner" style="font-size:{{ $size }}pt;top:{{ $size < 10 ? -8 : 0 }}pt">{{ $owner }}<div class="period">{{ $period }}</div></div>
</header>
<footer>{{ __('Copyright') }} ©{{ $generatedAt->year }}. Haztech. {{ __('All rights reserved.') }} {{ __('Generated on') }} {{ $generatedAt->format('d/m/Y H:i') }}</footer>


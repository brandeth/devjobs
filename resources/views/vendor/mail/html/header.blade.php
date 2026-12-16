{{-- Email header: the devjobs wordmark on the violet band, as in the site header. --}}
@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">{{ config('app.name') }}</a>
</td>
</tr>

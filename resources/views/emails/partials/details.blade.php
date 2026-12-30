{{-- Labelled values in a mail. Expects: $rows. No blank lines inside the table: they would end the HTML block and turn typed text into Markdown. --}}
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin: 0 0 16px;">
@foreach($rows as $label => $value)
<tr><td style="width: 30%; padding: 6px 16px 6px 0; vertical-align: top; color: #71717a; line-height: 1.5;">{{ $label }}:</td> <td style="padding: 6px 0; vertical-align: top; color: #18181b; line-height: 1.5; overflow-wrap: anywhere;">{!! nl2br(e($value), false) !!}</td></tr>
@endforeach
</table>

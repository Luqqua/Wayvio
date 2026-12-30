@extends('help.article-layout')
@section('meta_title', 'Header Modes — Link in Bio, Business & Business Header | ' . config('app.name'))
@section('meta_description', 'The three header layout modes in Wayvio: Link in Bio, Business (title focus) and Business Header (description focus) — what each mode does and when to use it.')
@section('breadcrumb_trail')<span class="here">Header Modes</span>@endsection
@section('art_title')Header Modes — logo, title or description in focus.@endsection
@section('art_lede')
  {{ config('app.name') }} offers three layout modes for the header area that control what gets visual priority and where your social icons appear. You can find this setting under <strong>Header area</strong> in the section <em>Logo/title/description layout</em>.
@endsection
@section('content')

  <h2 id="link-in-bio">Link in Bio (Focus logo)</h2>
  <p>The default mode. Your logo is the visual centrepiece of the header. Social media icons appear directly in the header area alongside your name and description.</p>
  <h3>When to use</h3>
  <ul>
    <li>Classic link-in-bio structure where the profile image or logo is the anchor</li>
    <li>Creators, personal brands and social-first pages</li>
    <li>You want social icons prominently at the top, immediately visible</li>
  </ul>

  <h2 id="business-title">Business (Focus title)</h2>
  <p>The title and name take centre stage. The layout is optimised for business presentations where the brand or company name should be immediately readable. Social icons move to the footer. The separate header banner is not available in this layout — the hero image can optionally be enabled on top.</p>
  <h3>When to use</h3>
  <ul>
    <li>Local businesses, service providers and companies with an established name</li>
    <li>You want a clear, professional first impression with the name in focus</li>
    <li>Social links are secondary — footer placement is sufficient</li>
  </ul>

  <h2 id="business-description">Business Header (Focus description)</h2>
  <p>The description is the dominant element — name and logo are present but noticeably smaller and recede into the background. Ideal when a new visitor needs to understand immediately what you offer. Social icons move to the footer. As with Business, the separate header banner is not available; the hero image can optionally be enabled on top.</p>
  <h3>When to use</h3>
  <ul>
    <li>Businesses or freelancers whose audience comes from search or ads and doesn't know them yet</li>
    <li>The description is essential for conversion</li>
    <li>You want explanatory text directly in the header</li>
  </ul>
  <p>This is the <strong>recommended starting layout</strong> for most users without an established brand.</p>

  <h2 id="comparison">Quick comparison</h2>
  <div class="table-scroll" role="region" aria-labelledby="comparison" tabindex="0">
  <table>
    <thead><tr><th>Mode</th><th>Focus</th><th>Social icons</th></tr></thead>
    <tbody>
      <tr><td>Link in Bio</td><td>Logo</td><td>Header</td></tr>
      <tr><td>Business</td><td>Title / name</td><td>Footer</td></tr>
      <tr><td>Business Header</td><td>Title + description</td><td>Footer</td></tr>
    </tbody>
  </table>
  </div>

@endsection
@section('related')
  <li><a href="{{ route('help.en.seitenaufbau') }}"><b>Recommended page structure</b><span>Getting Started · 5 min · Guide</span></a></li>
  <li><a href="{{ route('help.en.block-editor') }}"><b>All block types</b><span>Block Stack · 6 min · Reference</span></a></li>
  <li><a href="{{ route('help.en.quickstart.user') }}"><b>Quick start for users</b><span>Getting Started · 5 min · Step-by-step</span></a></li>
@endsection

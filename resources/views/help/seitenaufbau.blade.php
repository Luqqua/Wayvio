@extends('help.article-layout')

@section('meta_title', 'Vorgeschlagener Seitenaufbau — die optimale Block-Reihenfolge | ' . config('app.name'))
@section('meta_description', 'Welche Blöcke in welcher Reihenfolge wirken: der empfohlene Seitenaufbau für lokale Unternehmen, Kreative, Gastro und Link-in-Bio-Seiten.')

@section('breadcrumb_trail')
  <span class="here">Seitenaufbau</span>
@endsection

@section('art_title')Vorgeschlagener Seitenaufbau — die optimale Block-Reihenfolge für deinen Hub.@endsection

@section('art_lede')
  Die Reihenfolge deiner Blöcke beeinflusst, ob Besucher bleiben oder abspringen. Dieser Leitfaden zeigt dir bewährte Strukturen für verschiedene Ziele — von lokalen Unternehmen bis zur Link-in-Bio-Seite.
@endsection

@section('content')

  <h2 id="universell">Die universelle Basisstruktur</h2>
  <p>Diese Reihenfolge funktioniert für die meisten Ziele und Branchen als solider Ausgangspunkt:</p>

  <ol>
    <li>
      <strong>Kopfbereich</strong> — Wer bist du, was bietest du an? In einem Satz. Mit Profilbild oder Logo.
    </li>
    <li>
      <strong>Primärer CTA</strong> — Die wichtigste Aktion so weit oben wie möglich: Buchung, Kontaktaufnahme, Kauf. Kein Scrollen nötig.
    </li>
    <li>
      <strong>Kernangebot</strong> — 2–4 konkrete Leistungen oder Produkte mit kurzem Nutzen-Text.
    </li>
    <li>
      <strong>Vertrauenselemente</strong> — Bewertungen, Referenzen, Logos, Auszeichnungen. Beweise statt Behauptungen.
    </li>
    <li>
      <strong>Sekundäre Links</strong> — Social Media, Portfolio, weitere Seiten. Kein Ablenkungspotenzial oben, aber zugänglich.
    </li>
  </ol>

  <div class="callout tip">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
    <div>
      <p class="callout-title">Der erste sichtbare Bereich entscheidet</p>
      <p>Was Besucher ohne Scrollen sehen (Above the Fold), bestimmt ob sie bleiben. Der primäre CTA muss hier sichtbar sein — ohne Ausnahme.</p>
    </div>
  </div>

  <h2 id="lokales-unternehmen">Aufbau für lokale Unternehmen</h2>
  <p>Für Friseure, Restaurants, Handwerker, Ärzte, Coaches und ähnliche lokale Dienstleister:</p>
  <ol>
    <li>Kopfbereich (Name, Kurzbeschreibung, Foto oder Logo)</li>
    <li>Link „Jetzt Termin buchen“ oder Telefonnummer „Anrufen“ — ganz oben</li>
    <li>Leistungen (3–5 Leistungen kurz beschrieben)</li>
    <li>Kundenbewertungen (von dir eingetragen)</li>
    <li>Öffnungszeiten</li>
    <li>Externe Inhalte: Karte von Google Maps</li>
    <li>Kontaktformular als Fallback</li>
    <li>Seitensymbole für deine Social-Media-Profile</li>
  </ol>

  <h2 id="kreative">Aufbau für Kreative & Freelancer</h2>
  <p>Für Fotografen, Designer, Texter, Musiker und andere Kreative:</p>
  <ol>
    <li>Kopfbereich (Name und eine Kurzbeschreibung, die dein Alleinstellungsmerkmal in 5 Worten beschreibt)</li>
    <li>Link zu deinem wichtigsten Projekt oder ein eingebettetes Video</li>
    <li>Link „Projektanfrage stellen“ oder „Portfolio ansehen“</li>
    <li>Kundenbewertungen</li>
    <li>Link zu Portfolio-Website oder Behance/Dribbble</li>
    <li>Seitensymbole für deine Social-Media-Profile</li>
    <li>Kontaktformular</li>
  </ol>

  <h2 id="link-in-bio">Aufbau für Link-in-Bio-Seiten</h2>
  <p>Für Creator, Influencer oder alle, die ihre Bio-Links konsolidieren wollen:</p>
  <ol>
    <li>Kopfbereich (Profilbild, Name, kurze Bio)</li>
    <li>Wichtigster Link ganz oben (z.&nbsp;B. neuster YouTube-Upload, aktueller Drop)</li>
    <li>3–5 Links nach Relevanz sortiert</li>
    <li>Seitensymbole für deine Social-Media-Profile</li>
    <li>Optional ein Newsletter-Formular von Kit über „Externe Inhalte“</li>
  </ol>

  <div class="callout warn">
    <div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
    <div>
      <p class="callout-title">Maximal 8–10 Blöcke für den Start</p>
      <p>Jeder zusätzliche Block verdünnt die Aufmerksamkeit. Starte mit dem Minimum und füge nur dann hinzu, wenn Analytics zeigt, dass Besucher etwas Bestimmtes suchen.</p>
    </div>
  </div>

  <h2 id="ueberschriften">Wann lohnt sich eine Überschrift?</h2>
  <p>Eine Überschrift gliedert deine Seite. Sie macht Sinn als:</p>
  <ul>
    <li><strong>Trennung</strong> zwischen inhaltlichen Abschnitten (z.&nbsp;B. „Meine Leistungen“ vor den Leistungen)</li>
    <li><strong>Abschnitts-Einleitung</strong> weiter unten auf der Seite</li>
  </ul>
  <p>Ganz oben brauchst du keine. Dort stehen schon dein Name und deine Kurzbeschreibung aus dem Kopfbereich.</p>

@endsection

@section('related')
  <li><a href="{{ route('help.block-editor') }}"><b>Alle Block-Typen im Überblick</b><span>Block-Stapel · 6 Min · Referenz</span></a></li>
  <li><a href="{{ route('help.header-modi') }}"><b>Header-Modi verstehen</b><span>Block-Stapel · 4 Min · Anleitung</span></a></li>
  <li><a href="{{ route('help.analytics') }}"><b>Analytics verstehen</b><span>Analytics · 5 Min · Leitfaden</span></a></li>
@endsection
